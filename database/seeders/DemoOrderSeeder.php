<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Commandes de démonstration réparties sur les 20 derniers jours (sans toucher au stock).
 */
class DemoOrderSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::with('sizes')->get();
        $client = User::where('email', 'client@bzhomewear.ma')->first();
        $users = User::where('role', 'customer')->get();
        $cities = ['Casablanca', 'Rabat', 'Marrakech', 'Tanger', 'Fès', 'Agadir'];
        $statuses = [
            OrderStatus::Delivered, OrderStatus::Delivered, OrderStatus::Delivered, OrderStatus::Shipped,
            OrderStatus::Confirmed, OrderStatus::Pending, OrderStatus::Pending, OrderStatus::Cancelled,
        ];

        mt_srand(42);

        for ($i = 0; $i < 28; $i++) {
            $user = $i % 5 === 0 ? $client : ($i % 3 === 0 ? $users->random() : null);
            $status = $statuses[$i % count($statuses)];
            $createdAt = now()->subDays(mt_rand(0, 19))->setTime(mt_rand(8, 22), mt_rand(0, 59));

            $lines = $products->random(mt_rand(1, 3))->map(function (Product $p) {
                $qty = mt_rand(1, 2);
                $unit = $p->currentPrice();

                return [
                    'product_id' => $p->id,
                    'product_name' => $p->name,
                    'size' => $p->sizes->random()->size,
                    'unit_price' => $unit,
                    'quantity' => $qty,
                    'line_total' => $unit * $qty,
                ];
            });

            $subtotal = $lines->sum('line_total');
            $shipping = $subtotal >= config('shop.free_shipping_threshold') ? 0 : config('shop.shipping_fee');

            $order = Order::create([
                'number' => Order::generateNumber(),
                'user_id' => $user?->id,
                'customer_name' => $user?->name ?? fake('fr_FR')->name(),
                'phone' => $user?->phone ?? '06'.mt_rand(10000000, 99999999),
                'email' => $user?->email ?? fake()->safeEmail(),
                'city' => $cities[$i % count($cities)],
                'address' => mt_rand(1, 120).', rue '.fake('fr_FR')->lastName().', quartier '.['Maârif', 'Agdal', 'Guéliz', 'Hay Riad', 'Centre-ville'][$i % 5],
                'status' => $status,
                'payment_method' => PaymentMethod::CashOnDelivery,
                'payment_status' => match ($status) {
                    OrderStatus::Delivered => PaymentStatus::Paid,
                    OrderStatus::Cancelled => PaymentStatus::Failed,
                    default => PaymentStatus::Pending,
                },
                'subtotal' => $subtotal,
                'shipping_fee' => $shipping,
                'total' => $subtotal + $shipping,
            ]);
            $order->items()->createMany($lines->all());

            $reached = fn (OrderStatus $s) => $status !== OrderStatus::Cancelled
                && array_search($status, OrderStatus::timeline(), true) >= array_search($s, OrderStatus::timeline(), true);

            $order->forceFill([
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
                'confirmation_sent_at' => $createdAt,
                'confirmed_at' => $reached(OrderStatus::Confirmed) ? $createdAt->copy()->addHours(2) : null,
                'shipped_at' => $reached(OrderStatus::Shipped) ? $createdAt->copy()->addDay() : null,
                'delivered_at' => $reached(OrderStatus::Delivered) ? $createdAt->copy()->addDays(3) : null,
                'cancelled_at' => $status === OrderStatus::Cancelled ? $createdAt->copy()->addHours(5) : null,
            ])->save();
        }
    }
}
