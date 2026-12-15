<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Exceptions\CartException;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\InvalidOrderStatusTransition;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductSize;
use App\Models\User;
use App\Services\Cart\CartLine;
use App\Services\Payment\PaymentManager;
use App\Services\Payment\PaymentResult;
use App\Support\Phone;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(private readonly PaymentManager $payments) {}

    /**
     * Enregistre une commande de manière atomique :
     *  - verrouille (lockForUpdate) chaque ligne de stock concernée,
     *  - vérifie le stock par taille et relit les prix en base,
     *  - décrémente le stock, crée la commande et ses lignes.
     * Toute erreur annule l'ensemble (aucune commande, aucun stock modifié).
     *
     * @param  Collection<int, CartLine>  $lines
     * @param  array{customer_name:string, phone:string, email:string, city:string, address:string, notes?:?string}  $customer
     *
     * @throws CartException|InsufficientStockException
     */
    public function place(Collection $lines, array $customer, PaymentMethod $method, ?User $user = null): Order
    {
        if ($lines->isEmpty()) {
            throw new CartException('Votre panier est vide.');
        }
        if (! $this->payments->isAvailable($method)) {
            throw new CartException('Ce moyen de paiement n\'est pas disponible.');
        }

        // Regroupe par (produit, taille) et trie pour un ordre de verrouillage stable (évite les interblocages).
        $wanted = $lines
            ->groupBy(fn (CartLine $l) => $l->product->id.':'.$l->size)
            ->map(fn (Collection $g) => [
                'product_id' => $g->first()->product->id,
                'size' => $g->first()->size,
                'quantity' => (int) $g->sum(fn (CartLine $l) => $l->quantity),
            ])
            ->sortKeys()
            ->values();

        return DB::transaction(function () use ($wanted, $customer, $method, $user) {
            $subtotal = 0.0;
            $items = [];

            foreach ($wanted as $line) {
                $product = Product::query()->whereKey($line['product_id'])->first();

                $sizeRow = ProductSize::query()
                    ->where('product_id', $line['product_id'])
                    ->where('size', $line['size'])
                    ->lockForUpdate()
                    ->first();

                if (! $product || ! $product->is_active || ! $sizeRow) {
                    throw new InsufficientStockException($product->name ?? 'Produit', $line['size'], 0);
                }

                $quantity = min($line['quantity'], (int) config('shop.max_quantity_per_item'));
                if ($sizeRow->stock < $quantity) {
                    throw new InsufficientStockException($product->name, $line['size'], $sizeRow->stock);
                }

                // Prix recalculé côté serveur à partir de la base.
                $unitPrice = $product->currentPrice();
                $lineTotal = round($unitPrice * $quantity, 2);
                $subtotal += $lineTotal;

                // Décrément conditionnel : garde-fou supplémentaire en plus du verrou.
                $affected = ProductSize::query()
                    ->whereKey($sizeRow->id)
                    ->where('stock', '>=', $quantity)
                    ->decrement('stock', $quantity);

                if ($affected === 0) {
                    throw new InsufficientStockException($product->name, $line['size'], $sizeRow->fresh()->stock ?? 0);
                }

                $items[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'size' => $line['size'],
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'line_total' => $lineTotal,
                ];
            }

            $subtotal = round($subtotal, 2);
            $shipping = $subtotal >= (float) config('shop.free_shipping_threshold') ? 0.0 : (float) config('shop.shipping_fee');

            $order = Order::create([
                'number' => Order::generateNumber(),
                'user_id' => $user?->id,
                'customer_name' => trim($customer['customer_name']),
                'phone' => Phone::normalize($customer['phone']) ?? $customer['phone'],
                'email' => mb_strtolower(trim($customer['email'])),
                'city' => trim($customer['city']),
                'address' => trim($customer['address']),
                'notes' => $customer['notes'] ?? null,
                'status' => OrderStatus::Pending,
                'payment_method' => $method,
                'payment_status' => PaymentStatus::Pending,
                'subtotal' => $subtotal,
                'shipping_fee' => $shipping,
                'total' => round($subtotal + $shipping, 2),
            ]);

            $order->items()->createMany($items);

            return $order->load('items');
        });
    }

    /** Déclenche le moyen de paiement choisi (hors transaction). */
    public function processPayment(Order $order): PaymentResult
    {
        $result = $this->payments->gateway($order->payment_method)->process($order);

        $order->forceFill([
            'payment_status' => $result->status,
            'payment_reference' => $result->reference ?? $order->payment_reference,
        ])->save();

        return $result;
    }

    /**
     * Change le statut d'une commande. L'annulation réincrémente le stock par taille.
     *
     * @throws InvalidOrderStatusTransition
     */
    public function changeStatus(Order $order, OrderStatus $status): Order
    {
        return DB::transaction(function () use ($order, $status) {
            /** @var Order $locked */
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (! $locked->status->canTransitionTo($status)) {
                throw new InvalidOrderStatusTransition($locked->status, $status);
            }

            $timestamps = [
                OrderStatus::Confirmed->value => 'confirmed_at',
                OrderStatus::Shipped->value => 'shipped_at',
                OrderStatus::Delivered->value => 'delivered_at',
                OrderStatus::Cancelled->value => 'cancelled_at',
            ];

            $locked->status = $status;
            $locked->{$timestamps[$status->value]} = now();

            if ($status === OrderStatus::Cancelled) {
                $this->restock($locked);
                if ($locked->payment_status === PaymentStatus::Pending) {
                    $locked->payment_status = PaymentStatus::Failed;
                }
            }

            if ($status === OrderStatus::Delivered && $locked->payment_method === PaymentMethod::CashOnDelivery) {
                $locked->payment_status = PaymentStatus::Paid;
            }

            $locked->save();

            return $locked->load('items');
        });
    }

    private function restock(Order $order): void
    {
        foreach ($order->items()->get() as $item) {
            if (! $item->product_id) {
                continue;
            }
            $sizeRow = ProductSize::query()
                ->where('product_id', $item->product_id)
                ->where('size', $item->size)
                ->lockForUpdate()
                ->first();

            $sizeRow?->increment('stock', $item->quantity);
        }
    }
}
