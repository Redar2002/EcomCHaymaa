@props(['product'])
@php
    $stock = $product->totalStock();
    $low = config('shop.low_stock_threshold');
@endphp
<article {{ $attributes->merge(['class' => 'group relative flex flex-col']) }}>
    <div class="relative aspect-[4/5] overflow-hidden rounded-2xl bg-cream-200">
        @if ($url = $product->imageUrl())
            <img src="{{ $url }}" alt="{{ $product->name }}" loading="lazy" class="img-zoom h-full w-full object-cover {{ $stock === 0 ? 'opacity-60' : '' }}">
        @endif

        <div class="absolute left-3 top-3 flex flex-col items-start gap-1.5">
            @if ($product->isOnSale())
                <x-badge color="sale">−{{ $product->discountPercent() }} %</x-badge>
            @endif
            @if ($product->isNew())
                <x-badge color="new">Nouveau</x-badge>
            @endif
        </div>

        @if ($stock === 0)
            <span class="absolute bottom-3 left-3 rounded-full bg-ink-900/85 px-3 py-1.5 text-2xs font-semibold uppercase tracking-wider text-white">Épuisé</span>
        @else
            <span class="pointer-events-none absolute inset-x-3 bottom-3 hidden translate-y-2 items-center justify-center gap-2 rounded-lg bg-white/95 py-2.5 text-[0.8125rem] font-medium text-ink-900 opacity-0 shadow-soft backdrop-blur transition duration-300 ease-soft group-hover:translate-y-0 group-hover:opacity-100 md:flex">
                Voir le produit <x-icon name="arrow-right" class="h-4 w-4" />
            </span>
        @endif
    </div>

    <div class="flex flex-1 flex-col pt-4">
        <p class="eyebrow !text-ink-500">{{ $product->segment->label() }} · {{ $product->materialLabel() }}</p>
        <h3 class="mt-1.5 font-sans text-[0.9375rem] font-medium leading-snug text-ink-900">
            <a href="{{ route('products.show', $product) }}" class="focus-ring rounded-sm after:absolute after:inset-0 after:content-['']">{{ $product->name }}</a>
        </h3>
        <div class="mt-auto flex items-end justify-between gap-2 pt-2">
            <x-price :product="$product" />
            @if ($stock > 0 && $stock <= $low)
                <span class="text-2xs font-medium text-camel-700">Plus que {{ $stock }}</span>
            @endif
        </div>
    </div>
</article>
