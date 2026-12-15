<?php

namespace App\Services\Cart;

use Illuminate\Support\Collection;

final class CartSummary
{
    /** @param Collection<int, CartLine> $lines */
    public function __construct(
        public readonly Collection $lines,
        public readonly float $subtotal,
        public readonly float $shipping,
        public readonly float $freeShippingThreshold,
    ) {}

    /** @param Collection<int, CartLine> $lines */
    public static function fromLines(Collection $lines): self
    {
        $subtotal = round($lines->sum(fn (CartLine $l) => $l->total()), 2);
        $threshold = (float) config('shop.free_shipping_threshold');
        $shipping = ($lines->isEmpty() || $subtotal >= $threshold) ? 0.0 : (float) config('shop.shipping_fee');

        return new self($lines, $subtotal, $shipping, $threshold);
    }

    public function total(): float
    {
        return round($this->subtotal + $this->shipping, 2);
    }

    public function count(): int
    {
        return (int) $this->lines->sum(fn (CartLine $l) => $l->quantity);
    }

    public function isEmpty(): bool
    {
        return $this->lines->isEmpty();
    }

    public function hasFreeShipping(): bool
    {
        return ! $this->isEmpty() && $this->shipping == 0.0;
    }

    public function remainingForFreeShipping(): float
    {
        return max(0, round($this->freeShippingThreshold - $this->subtotal, 2));
    }

    /** Progression (0-100) vers la livraison gratuite. */
    public function freeShippingProgress(): int
    {
        if ($this->freeShippingThreshold <= 0) {
            return 100;
        }

        return (int) min(100, floor($this->subtotal / $this->freeShippingThreshold * 100));
    }

    public function hasUnavailableLines(): bool
    {
        return $this->lines->contains(fn (CartLine $l) => ! $l->isAvailable());
    }

    public function toArray(): array
    {
        return [
            'count' => $this->count(),
            'subtotal' => $this->subtotal,
            'shipping' => $this->shipping,
            'total' => $this->total(),
            'subtotal_formatted' => format_mad($this->subtotal),
            'shipping_formatted' => $this->shipping > 0 ? format_mad($this->shipping) : 'Offerte',
            'total_formatted' => format_mad($this->total()),
            'remaining_for_free_shipping' => $this->remainingForFreeShipping(),
            'free_shipping_progress' => $this->freeShippingProgress(),
        ];
    }
}
