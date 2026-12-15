<?php

namespace App\Services\Cart;

use App\Models\Product;

/**
 * Ligne de panier « résolue » : le produit est rechargé depuis la base et le prix
 * est toujours recalculé côté serveur (jamais lu depuis la session).
 */
final class CartLine
{
    public function __construct(
        public readonly string $key,
        public readonly Product $product,
        public readonly string $size,
        public readonly int $quantity,
        public readonly int $availableStock,
    ) {}

    public function unitPrice(): float
    {
        return $this->product->currentPrice();
    }

    public function total(): float
    {
        return round($this->unitPrice() * $this->quantity, 2);
    }

    public function maxQuantity(): int
    {
        return max(0, min((int) config('shop.max_quantity_per_item'), $this->availableStock));
    }

    public function isAvailable(): bool
    {
        return $this->product->is_active && $this->availableStock >= $this->quantity && $this->quantity > 0;
    }
}
