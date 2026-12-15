@props(['product' => null, 'amount' => null, 'old' => null, 'size' => 'md'])
@php
    if ($product) {
        $amount = $product->currentPrice();
        $old = $product->isOnSale() ? $product->price : null;
    }
    $sizes = ['sm' => 'text-sm', 'md' => 'text-base', 'lg' => 'text-2xl', 'xl' => 'text-3xl'];
@endphp
<div {{ $attributes->merge(['class' => 'flex flex-wrap items-baseline gap-x-2']) }}>
    <span class="font-display font-semibold {{ $old ? 'text-primary-600' : 'text-sand-900' }} {{ $sizes[$size] ?? $sizes['md'] }}">{{ format_mad($amount) }}</span>
    @if ($old)
        <span class="text-sm text-sand-500 line-through" aria-label="Prix initial">{{ format_mad($old) }}</span>
    @endif
</div>
