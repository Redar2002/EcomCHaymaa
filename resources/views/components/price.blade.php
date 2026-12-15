@props(['product' => null, 'amount' => null, 'old' => null, 'size' => 'md'])
@php
    if ($product) {
        $amount = $product->currentPrice();
        $old = $product->isOnSale() ? $product->price : null;
    }
    $sizes = ['sm' => 'text-sm', 'md' => 'text-[0.9375rem]', 'lg' => 'text-xl', 'xl' => 'text-2xl sm:text-[1.75rem]'];
@endphp
<p {{ $attributes->merge(['class' => 'flex flex-wrap items-baseline gap-x-2 gap-y-0.5']) }}>
    @if ($old)<span class="sr-only">Prix promotionnel :</span>@endif
    <span class="font-display font-medium tabular-nums {{ $old ? 'text-primary-700' : 'text-ink-900' }} {{ $sizes[$size] ?? $sizes['md'] }}">{{ format_mad($amount) }}</span>
    @if ($old)
        <span class="sr-only">au lieu de</span>
        <span class="text-[0.8125rem] tabular-nums text-ink-500 line-through decoration-ink-400">{{ format_mad($old) }}</span>
    @endif
</p>
