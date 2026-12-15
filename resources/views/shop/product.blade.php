@php
    $images = $product->images->map(fn ($i) => ['url' => $i->url(), 'alt' => $i->alt ?: $product->name])->values();
    $sizes = $product->sizes->map(fn ($s) => ['size' => $s->size, 'stock' => $s->stock])->values();
    $totalStock = $product->totalStock();
    $low = config('shop.low_stock_threshold');
@endphp
<x-app-layout :title="$product->name" :description="\Illuminate\Support\Str::limit($product->description, 155)">
    <div class="container-page py-8">
        <x-breadcrumbs :items="[
            'Boutique' => route('shop.index'),
            $product->category->name => route('shop.index', ['categorie' => $product->category->slug]),
            $product->name => null,
        ]" />

        <div class="mt-6 grid gap-10 lg:grid-cols-2">
            {{-- Galerie --}}
            <div x-data="gallery(@js($images))" class="lg:sticky lg:top-24 lg:self-start">
                <div class="relative overflow-hidden rounded-4xl bg-sand-200 shadow-soft">
                    @if ($images->isNotEmpty())
                        <button type="button" @click="open = true" class="block w-full cursor-zoom-in" aria-label="Agrandir l'image">
                            <img :src="images[current].url" :alt="images[current].alt" src="{{ $images[0]['url'] }}" alt="{{ $product->name }}" class="aspect-[4/5] w-full object-cover">
                        </button>
                        <span class="pointer-events-none absolute bottom-4 right-4 flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-sand-700 shadow"><x-icon name="zoom" class="h-5 w-5" /></span>
                        <template x-if="images.length > 1">
                            <div>
                                <button type="button" @click="prev" class="absolute left-3 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 shadow hover:bg-white" aria-label="Image précédente"><x-icon name="chevron-left" class="h-5 w-5" /></button>
                                <button type="button" @click="next" class="absolute right-3 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 shadow hover:bg-white" aria-label="Image suivante"><x-icon name="chevron-right" class="h-5 w-5" /></button>
                            </div>
                        </template>
                    @else
                        <div class="flex aspect-[4/5] items-center justify-center text-sand-500"><x-icon name="photo" class="h-12 w-12" /></div>
                    @endif
                    <div class="absolute left-4 top-4 flex flex-col gap-2">
                        @if ($product->isOnSale())<x-badge color="primary">-{{ $product->discountPercent() }} %</x-badge>@endif
                        @if ($product->isNew())<x-badge color="rose" class="bg-white/90">Nouveau</x-badge>@endif
                    </div>
                </div>

                @if ($images->count() > 1)
                    <div class="mt-4 grid grid-cols-5 gap-3">
                        @foreach ($images as $i => $image)
                            <button type="button" @click="show({{ $i }})" :class="current === {{ $i }} ? 'ring-2 ring-primary-500' : 'opacity-70 hover:opacity-100'" class="overflow-hidden rounded-2xl bg-sand-200 transition" aria-label="Voir l'image {{ $i + 1 }}">
                                <img src="{{ $image['url'] }}" alt="" class="aspect-square w-full object-cover" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif

                {{-- Plein écran --}}
                <template x-teleport="body">
                    <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-[70] flex items-center justify-center bg-sand-900/95 p-4"
                         @keydown.escape.window="open = false" @keydown.arrow-right.window="open && next()" @keydown.arrow-left.window="open && prev()" role="dialog" aria-modal="true" aria-label="Galerie plein écran">
                        <button type="button" @click="open = false" class="absolute right-4 top-4 rounded-full bg-white/10 p-3 text-white hover:bg-white/20" aria-label="Fermer"><x-icon name="x" class="h-6 w-6" /></button>
                        <button type="button" x-show="images.length > 1" @click="prev" class="absolute left-4 rounded-full bg-white/10 p-3 text-white hover:bg-white/20" aria-label="Précédente"><x-icon name="chevron-left" class="h-6 w-6" /></button>
                        <img :src="images[current]?.url" :alt="images[current]?.alt" class="max-h-[90vh] max-w-full rounded-3xl object-contain" @click.outside="open = false">
                        <button type="button" x-show="images.length > 1" @click="next" class="absolute right-4 rounded-full bg-white/10 p-3 text-white hover:bg-white/20" aria-label="Suivante"><x-icon name="chevron-right" class="h-6 w-6" /></button>
                        <p class="absolute bottom-4 text-sm text-white/70" x-text="(current + 1) + ' / ' + images.length"></p>
                    </div>
                </template>
            </div>

            {{-- Infos --}}
            <div>
                <p class="text-sm font-medium uppercase tracking-wider text-primary-600">{{ $product->segment->label() }} · {{ $product->category->name }}</p>
                <h1 class="mt-2 font-display text-3xl font-semibold leading-tight sm:text-4xl">{{ $product->name }}</h1>
                <x-price :product="$product" size="xl" class="mt-4" />
                @if ($product->isOnSale())
                    <p class="mt-1 text-sm font-medium text-emerald-700">Vous économisez {{ format_mad((float) $product->price - $product->currentPrice()) }}</p>
                @endif

                <div class="mt-4 flex flex-wrap gap-2">
                    <x-badge color="gray">Matière : {{ $product->materialLabel() }}</x-badge>
                    @if ($totalStock === 0)
                        <x-badge color="red">Rupture de stock</x-badge>
                    @elseif ($totalStock <= $low)
                        <x-badge color="amber">Plus que {{ $totalStock }} en stock</x-badge>
                    @else
                        <x-badge color="green"><x-icon name="check" class="h-3.5 w-3.5" /> En stock</x-badge>
                    @endif
                </div>

                <div class="mt-8 rounded-4xl bg-white p-6 shadow-soft"
                     x-data="addToCart({ url: @js(route('cart.store')), productId: {{ $product->id }}, sizes: @js($sizes), max: {{ (int) config('shop.max_quantity_per_item') }} })">
                    <form method="POST" action="{{ route('cart.store') }}" @submit.prevent="submit">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <fieldset>
                            <legend class="form-label">Taille</legend>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($product->sizes as $size)
                                    <label class="relative">
                                        <input type="radio" name="size" value="{{ $size->size }}" class="peer sr-only" @disabled($size->stock < 1) @change="select(@js($size->size))" :checked="size === @js($size->size)">
                                        <span class="flex min-w-12 cursor-pointer items-center justify-center rounded-2xl border px-4 py-2.5 text-sm font-medium transition
                                                     {{ $size->stock < 1 ? 'cursor-not-allowed border-sand-200 text-sand-400 line-through' : 'border-sand-300 hover:border-primary-400' }}"
                                              :class="size === @js($size->size) ? '!border-primary-500 bg-primary-50 text-primary-700 ring-1 ring-primary-500' : ''">
                                            {{ $size->size }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            <p class="mt-2 h-5 text-sm" aria-live="polite">
                                <template x-if="size && stock > 0 && stock <= {{ $low }}"><span class="font-medium text-amber-700" x-text="'Plus que ' + stock + ' pièce(s) dans cette taille'"></span></template>
                                <template x-if="size && stock > {{ $low }}"><span class="text-emerald-700">Disponible</span></template>
                            </p>
                        </fieldset>

                        <div class="mt-4 flex flex-wrap items-end gap-4">
                            <div>
                                <span class="form-label" id="qty-label">Quantité</span>
                                <div class="flex items-center rounded-full border border-sand-300 bg-white" role="group" aria-labelledby="qty-label">
                                    <button type="button" @click="dec" class="p-3 text-sand-600 hover:text-primary-600" aria-label="Diminuer"><x-icon name="minus" class="h-4 w-4" /></button>
                                    <input type="number" name="quantity" x-model.number="quantity" min="1" :max="maxQty" value="1" class="w-12 border-0 p-0 text-center font-semibold focus:ring-0" aria-label="Quantité">
                                    <button type="button" @click="inc" class="p-3 text-sand-600 hover:text-primary-600" aria-label="Augmenter"><x-icon name="plus" class="h-4 w-4" /></button>
                                </div>
                            </div>
                            <x-button variant="gradient" size="lg" class="flex-1" ::disabled="loading || {{ $totalStock === 0 ? 'true' : 'false' }}" icon="bag">
                                <span x-text="loading ? 'Ajout…' : '{{ $totalStock === 0 ? 'Indisponible' : 'Ajouter au panier' }}'">{{ $totalStock === 0 ? 'Indisponible' : 'Ajouter au panier' }}</span>
                            </x-button>
                        </div>
                        <p x-show="error" x-text="error" x-cloak class="mt-3 text-sm font-medium text-red-600" role="alert"></p>
                        @error('size')<p class="mt-3 text-sm font-medium text-red-600">{{ $message }}</p>@enderror
                    </form>

                    <ul class="mt-6 space-y-2 border-t border-sand-200 pt-5 text-sm text-sand-700">
                        <li class="flex items-center gap-2"><x-icon name="truck" class="h-5 w-5 text-primary-500" /> Livraison {{ format_mad(config('shop.shipping_fee')) }}, offerte dès {{ format_mad(config('shop.free_shipping_threshold')) }}</li>
                        <li class="flex items-center gap-2"><x-icon name="cash" class="h-5 w-5 text-primary-500" /> Paiement à la livraison</li>
                        <li class="flex items-center gap-2"><x-icon name="return" class="h-5 w-5 text-primary-500" /> Échange possible sous 7 jours</li>
                    </ul>
                </div>

                @if ($product->description)
                    <div class="mt-8">
                        <h2 class="text-lg font-semibold">Description</h2>
                        <div class="mt-3 space-y-3 leading-relaxed text-sand-700">{!! nl2br(e($product->description)) !!}</div>
                    </div>
                @endif
            </div>
        </div>

        @if ($related->isNotEmpty())
            <section class="mt-20">
                <h2 class="section-title mb-8">Vous aimerez aussi</h2>
                <div class="grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
                    @foreach ($related as $item)
                        <x-product-card :product="$item" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
