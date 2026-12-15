@props(['product'])
@php
    $stock = $product->totalStock();
@endphp
<article {{ $attributes->merge(['class' => 'group relative flex flex-col overflow-hidden rounded-3xl bg-white shadow-soft transition duration-300 hover:-translate-y-1 hover:shadow-cosy']) }}>
    <a href="{{ route('products.show', $product) }}" class="relative block aspect-[4/5] overflow-hidden bg-sand-200">
        @if ($url = $product->imageUrl())
            <img src="{{ $url }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        @endif
        <div class="absolute left-3 top-3 flex flex-col gap-1.5">
            @if ($product->isOnSale())
                <x-badge color="primary">-{{ $product->discountPercent() }} %</x-badge>
            @endif
            @if ($product->isNew())
                <x-badge color="rose" class="bg-white/90">Nouveau</x-badge>
            @endif
        </div>
        @if ($stock === 0)
            <div class="absolute inset-x-3 bottom-3 rounded-full bg-sand-900/80 py-1 text-center text-xs font-semibold text-white">Rupture de stock</div>
        @endif
    </a>
    <div class="flex flex-1 flex-col gap-1 p-4">
        <p class="text-xs uppercase tracking-wider text-sand-500">{{ $product->segment->label() }} · {{ $product->materialLabel() }}</p>
        <h3 class="font-display text-base font-medium leading-snug text-sand-900">
            <a href="{{ route('products.show', $product) }}" class="after:absolute after:inset-0 focus:outline-none">{{ $product->name }}</a>
        </h3>
        <x-price :product="$product" class="mt-auto pt-2" />
    </div>
</article>
