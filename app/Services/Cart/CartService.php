<?php

namespace App\Services\Cart;

use App\Exceptions\CartException;
use App\Models\Product;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Collection;

/**
 * Panier stocké en session sous une forme minimale :
 *   ['{product_id}:{taille}' => quantité]
 * Prix, noms et stocks sont toujours relus depuis la base.
 */
class CartService
{
    public const SESSION_KEY = 'cart';

    public function __construct(private readonly Session $session) {}

    public static function key(int $productId, string $size): string
    {
        return $productId.':'.$size;
    }

    /** @return array<string, int> */
    public function raw(): array
    {
        $items = $this->session->get(self::SESSION_KEY, []);

        return is_array($items) ? $items : [];
    }

    public function maxPerItem(): int
    {
        return (int) config('shop.max_quantity_per_item');
    }

    /**
     * Ajoute une quantité au panier (cumulée avec l'existant).
     *
     * @throws CartException
     */
    public function add(Product $product, string $size, int $quantity = 1): int
    {
        if (! $product->is_active) {
            throw new CartException('Ce produit n\'est plus disponible.');
        }
        if ($quantity < 1) {
            throw new CartException('La quantité doit être au moins de 1.');
        }

        $sizeRow = $product->sizes()->where('size', $size)->first();
        if (! $sizeRow) {
            throw new CartException('Veuillez choisir une taille valide.');
        }
        if ($sizeRow->stock < 1) {
            throw new CartException('Cette taille est en rupture de stock.');
        }

        $key = self::key($product->id, $size);
        $items = $this->raw();
        $current = $items[$key] ?? 0;
        $limit = min($this->maxPerItem(), $sizeRow->stock);

        if ($current >= $limit) {
            throw new CartException($limit === $this->maxPerItem()
                ? "Vous avez atteint la quantité maximale ({$limit}) pour cet article."
                : "Il ne reste que {$sizeRow->stock} pièce(s) disponible(s) dans cette taille.");
        }

        $items[$key] = min($limit, $current + $quantity);
        $this->persist($items);

        return $items[$key];
    }

    /**
     * Définit la quantité d'une ligne (0 = suppression).
     *
     * @throws CartException
     */
    public function update(string $key, int $quantity): void
    {
        $items = $this->raw();
        if (! array_key_exists($key, $items)) {
            throw new CartException('Cet article n\'est pas dans votre panier.');
        }

        if ($quantity <= 0) {
            $this->remove($key);

            return;
        }

        [$productId, $size] = $this->parseKey($key);
        $product = Product::active()->with('sizes')->find($productId);
        if (! $product) {
            $this->remove($key);
            throw new CartException('Ce produit n\'est plus disponible et a été retiré du panier.');
        }

        $stock = $product->stockFor($size);
        $limit = min($this->maxPerItem(), $stock);
        if ($limit < 1) {
            $this->remove($key);
            throw new CartException('Cette taille est désormais en rupture et a été retirée du panier.');
        }

        $items[$key] = min($quantity, $limit);
        $this->persist($items);

        if ($quantity > $limit) {
            throw new CartException("Quantité ajustée à {$limit} (maximum disponible).");
        }
    }

    public function remove(string $key): void
    {
        $items = $this->raw();
        unset($items[$key]);
        $this->persist($items);
    }

    public function clear(): void
    {
        $this->session->forget(self::SESSION_KEY);
    }

    public function count(): int
    {
        return (int) array_sum($this->raw());
    }

    public function isEmpty(): bool
    {
        return $this->raw() === [];
    }

    /**
     * Résout les lignes depuis la base. Les lignes invalides (produit supprimé,
     * désactivé, taille inexistante) sont retirées silencieusement de la session.
     *
     * @return Collection<int, CartLine>
     */
    public function lines(): Collection
    {
        $items = $this->raw();
        if ($items === []) {
            return collect();
        }

        $ids = collect(array_keys($items))->map(fn ($k) => $this->parseKey($k)[0])->unique()->all();
        $products = Product::query()->whereIn('id', $ids)->with(['sizes', 'mainImage', 'category'])->get()->keyBy('id');

        $lines = collect();
        $clean = [];
        foreach ($items as $key => $qty) {
            [$productId, $size] = $this->parseKey($key);
            $product = $products->get($productId);
            $qty = (int) $qty;

            if (! $product || ! $product->is_active || ! $product->sizes->contains('size', $size) || $qty < 1) {
                continue;
            }

            $qty = min($qty, $this->maxPerItem());
            $clean[$key] = $qty;
            $lines->push(new CartLine($key, $product, $size, $qty, $product->stockFor($size)));
        }

        if ($clean !== $items) {
            $this->persist($clean);
        }

        return $lines;
    }

    public function summary(): CartSummary
    {
        return CartSummary::fromLines($this->lines());
    }

    /** @return array{0:int,1:string} */
    private function parseKey(string $key): array
    {
        $parts = explode(':', $key, 2);

        return [(int) $parts[0], $parts[1] ?? ''];
    }

    private function persist(array $items): void
    {
        $this->session->put(self::SESSION_KEY, $items);
    }
}
