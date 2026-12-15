@props(['product', 'quickAdd' => true])
@php
    $stock = $product->totalStock();
    $low = config('shop.low_stock_threshold');
    $url = $product->imageUrl();
    // Second visuel (révélé au survol) et tailles pour l'ajout rapide — uniquement si déjà chargés (pas de requête N+1).
    $alt = $product->relationLoaded('images') ? $product->images->firstWhere(fn ($img) => $img->url() !== $url) : null;
    $sizes = $product->relationLoaded('sizes') ? $product->sizes->map(fn ($s) => ['size' => $s->size, 'stock' => $s->stock])->values() : null;
    $canQuickAdd = $quickAdd && $sizes !== null && $stock > 0;
@endphp
<article {{ $attributes->merge(['class' => 'group relative flex flex-col']) }}
         @if ($canQuickAdd) x-data="quickAdd(@js(['productId' => $product->id, 'sizes' => $sizes]))" @keydown.escape="open = false" @endif>
    <div class="relative aspect-[4/5] overflow-hidden rounded-xl bg-cream-200">
        @if ($url)
            <img src="{{ $url }}" alt="{{ $product->name }}" loading="lazy" @if ($canQuickAdd) x-ref="fly" @endif
                 class="img-zoom absolute inset-0 h-full w-full object-cover {{ $stock === 0 ? 'opacity-60' : '' }}">
        @endif
        @if ($alt)
            <img src="{{ $alt->url() }}" alt="" loading="lazy" aria-hidden="true"
                 class="absolute inset-0 h-full w-full object-cover opacity-0 transition-opacity duration-700 ease-soft group-hover:opacity-100 motion-reduce:hidden">
        @endif

        <div class="pointer-events-none absolute left-3 top-3 z-10 flex flex-col items-start gap-1.5">
            @if ($product->isOnSale())
                <x-badge color="sale">−{{ $product->discountPercent() }} %</x-badge>
            @endif
            @if ($product->isNew())
                <x-badge color="new">Nouveau</x-badge>
            @endif
        </div>

        @if ($stock === 0)
            <span class="absolute bottom-3 left-3 rounded-full bg-ink-900/85 px-3 py-1.5 text-2xs font-semibold uppercase tracking-wider text-white">Épuisé</span>
        @elseif ($canQuickAdd)
            {{-- Ajout rapide --}}
            <div class="absolute inset-x-3 bottom-3 z-20">
                <div x-show="open" x-cloak x-transition:enter="transition ease-soft duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:leave="transition duration-150" x-transition:leave-end="opacity-0"
                     class="mb-2 rounded-lg bg-white/95 p-2.5 shadow-lift backdrop-blur" @click.outside="open = false">
                    <p class="px-1 pb-2 text-2xs font-semibold uppercase tracking-wider text-ink-500">Choisir une taille</p>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach ($sizes as $s)
                            <button type="button" @click="add(@js($s['size']))" @disabled($s['stock'] < 1) :disabled="loading !== null"
                                    class="flex h-8 min-w-9 items-center justify-center rounded-md border border-line px-2 text-xs font-medium text-ink-800 transition hover:border-ink-900 hover:bg-ink-900 hover:text-white disabled:cursor-not-allowed disabled:border-dashed disabled:text-ink-300 disabled:line-through disabled:hover:bg-transparent">
                                <span x-show="loading !== @js($s['size'])">{{ $s['size'] }}</span>
                                <span x-show="loading === @js($s['size'])" x-cloak class="h-3 w-3 animate-spin rounded-full border-2 border-current border-r-transparent" aria-label="Ajout…"></span>
                            </button>
                        @endforeach
                    </div>
                </div>
                <button type="button" @click="trigger()" :aria-expanded="open" :disabled="loading !== null"
                        class="flex w-full items-center justify-center gap-2 rounded-lg bg-white/95 py-2.5 text-[0.8125rem] font-medium text-ink-900 shadow-soft backdrop-blur transition duration-300 ease-soft hover:bg-primary-500 hover:text-white focus-visible:opacity-100 focus-visible:ring-2 focus-visible:ring-primary-500 md:translate-y-2 md:opacity-0 md:group-hover:translate-y-0 md:group-hover:opacity-100"
                        :class="open && '!translate-y-0 !opacity-100'" aria-label="Ajout rapide : {{ $product->name }}">
                    <x-icon name="plus" class="h-4 w-4" /> <span class="hidden sm:inline">Ajout rapide</span><span class="sm:hidden">Ajouter</span>
                </button>
            </div>
        @else
            <span class="pointer-events-none absolute inset-x-3 bottom-3 hidden translate-y-2 items-center justify-center gap-2 rounded-lg bg-white/95 py-2.5 text-[0.8125rem] font-medium text-ink-900 opacity-0 shadow-soft backdrop-blur transition duration-300 ease-soft group-hover:translate-y-0 group-hover:opacity-100 md:flex">
                Voir le produit <x-icon name="arrow-right" class="h-4 w-4" />
            </span>
        @endif
    </div>

    <div class="flex flex-1 flex-col pt-4">
        <p class="eyebrow !text-ink-500">{{ $product->segment->label() }} · {{ $product->materialLabel() }}</p>
        <h3 class="mt-1.5 font-sans text-[0.9375rem] font-medium leading-snug text-ink-900">
            <a href="{{ route('products.show', $product) }}" class="focus-ring rounded-sm transition after:absolute after:inset-0 after:z-0 after:content-[''] group-hover:text-primary-700">{{ $product->name }}</a>
        </h3>
        <div class="mt-auto flex items-end justify-between gap-2 pt-2">
            <x-price :product="$product" />
            @if ($stock > 0 && $stock <= $low)
                <span class="text-2xs font-medium text-camel-700">Plus que {{ $stock }}</span>
            @endif
        </div>
    </div>
</article>
