@php
    $images = $product->images->map(fn ($i) => ['url' => $i->url(), 'alt' => $i->alt ?: $product->name])->values();
    $sizes = $product->sizes->map(fn ($s) => ['size' => $s->size, 'stock' => $s->stock])->values();
    $totalStock = $product->totalStock();
    $low = config('shop.low_stock_threshold');
    $soldOut = $totalStock === 0;
@endphp
<x-app-layout :title="$product->name" :description="\Illuminate\Support\Str::limit($product->description, 155)">
    <div class="container-page pb-28 pt-6 sm:pt-8 lg:pb-8">
        <x-breadcrumbs :items="[
            'Boutique' => route('shop.index'),
            $product->category->name => route('shop.index', ['categorie' => $product->category->slug]),
            $product->name => null,
        ]" />

        <div class="mt-6 grid gap-10 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,1fr)] lg:gap-16">
            {{-- Galerie --}}
            <div x-data="gallery(@js($images))" class="lg:sticky lg:top-28 lg:self-start">
                <div class="flex flex-col-reverse gap-3 lg:flex-row lg:gap-4">
                    @if ($images->count() > 1)
                        <div class="scrollbar-none flex gap-3 overflow-x-auto lg:w-20 lg:flex-col lg:overflow-visible" role="list" aria-label="Miniatures">
                            @foreach ($images as $i => $image)
                                <button type="button" role="listitem" @click="show({{ $i }})"
                                        :class="current === {{ $i }} ? 'ring-2 ring-ink-900 ring-offset-2 ring-offset-cream-100' : 'opacity-60 hover:opacity-100'"
                                        class="w-16 shrink-0 overflow-hidden rounded-xl bg-cream-200 transition focus-ring lg:w-full" aria-label="Voir l'image {{ $i + 1 }}">
                                    <img src="{{ $image['url'] }}" alt="" class="aspect-[4/5] w-full object-cover" loading="lazy">
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <div class="relative flex-1 overflow-hidden rounded-3xl bg-cream-200">
                        @if ($images->isNotEmpty())
                            <button type="button" @click="open = true" class="group block w-full cursor-zoom-in" aria-label="Agrandir l'image">
                                <img data-fly-source :src="images[current].url" :alt="images[current].alt" src="{{ $images[0]['url'] }}" alt="{{ $product->name }}" class="aspect-[4/5] w-full object-cover transition duration-700 ease-soft group-hover:scale-[1.02]">
                                <span class="pointer-events-none absolute bottom-4 right-4 flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-ink-800 shadow-soft backdrop-blur transition group-hover:scale-105"><x-icon name="zoom" class="h-4 w-4" /></span>
                            </button>
                            <template x-if="images.length > 1">
                                <div>
                                    <button type="button" @click="prev" class="absolute left-3 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-ink-800 shadow-soft transition hover:bg-white lg:hidden" aria-label="Image précédente"><x-icon name="chevron-left" class="h-4 w-4" /></button>
                                    <button type="button" @click="next" class="absolute right-3 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-ink-800 shadow-soft transition hover:bg-white lg:hidden" aria-label="Image suivante"><x-icon name="chevron-right" class="h-4 w-4" /></button>
                                </div>
                            </template>
                        @else
                            <div class="flex aspect-[4/5] items-center justify-center text-ink-400"><x-icon name="photo" class="h-12 w-12" /></div>
                        @endif
                        <div class="pointer-events-none absolute left-4 top-4 flex flex-col items-start gap-2">
                            @if ($product->isOnSale())<x-badge color="sale">−{{ $product->discountPercent() }} %</x-badge>@endif
                            @if ($product->isNew())<x-badge color="new">Nouveau</x-badge>@endif
                        </div>
                    </div>
                </div>

                {{-- Plein écran --}}
                <template x-teleport="body">
                    <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-[70] flex items-center justify-center bg-ink-900/95 p-4"
                         @keydown.escape.window="open = false" @keydown.arrow-right.window="open && next()" @keydown.arrow-left.window="open && prev()" role="dialog" aria-modal="true" aria-label="Galerie plein écran">
                        <button type="button" @click="open = false" class="absolute right-4 top-4 rounded-full bg-white/10 p-3 text-white transition hover:bg-white/20" aria-label="Fermer"><x-icon name="x" class="h-5 w-5" /></button>
                        <button type="button" x-show="images.length > 1" @click="prev" class="absolute left-4 rounded-full bg-white/10 p-3 text-white transition hover:bg-white/20" aria-label="Précédente"><x-icon name="chevron-left" class="h-5 w-5" /></button>
                        <img :src="images[current]?.url" :alt="images[current]?.alt" class="max-h-[90vh] max-w-full rounded-2xl object-contain" @click.outside="open = false">
                        <button type="button" x-show="images.length > 1" @click="next" class="absolute right-4 rounded-full bg-white/10 p-3 text-white transition hover:bg-white/20" aria-label="Suivante"><x-icon name="chevron-right" class="h-5 w-5" /></button>
                        <p class="absolute bottom-5 text-sm tabular-nums text-white/70" x-text="(current + 1) + ' / ' + images.length"></p>
                    </div>
                </template>
            </div>

            {{-- Infos + achat (un seul composant addToCart, partagé avec la barre mobile) --}}
            <div x-data="addToCart({ url: @js(route('cart.store')), productId: {{ $product->id }}, sizes: @js($sizes), max: {{ (int) config('shop.max_quantity_per_item') }} })">
                <p class="eyebrow">{{ $product->segment->label() }} · {{ $product->category->name }}</p>
                <h1 class="mt-3 font-display text-3xl font-medium leading-tight tracking-tight text-ink-900 sm:text-[2.5rem]">{{ $product->name }}</h1>

                <div class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-2">
                    <x-price :product="$product" size="xl" />
                    @if ($product->isOnSale())
                        <span class="rounded-full bg-sage-100 px-3 py-1 text-xs font-medium text-sage-700">Vous économisez {{ format_mad((float) $product->price - $product->currentPrice()) }}</span>
                    @endif
                </div>

                <dl class="mt-6 flex flex-wrap gap-x-8 gap-y-3 border-y border-ink-100 py-4 text-sm">
                    <div>
                        <dt class="text-ink-500">Matière</dt>
                        <dd class="mt-0.5 font-medium text-ink-900">{{ $product->materialLabel() }}</dd>
                    </div>
                    <div>
                        <dt class="text-ink-500">Disponibilité</dt>
                        <dd class="mt-0.5 flex items-center gap-2 font-medium">
                            @if ($soldOut)
                                <span class="h-2 w-2 rounded-full bg-red-500" aria-hidden="true"></span><span class="text-red-700">Rupture de stock</span>
                            @elseif ($totalStock <= $low)
                                <span class="h-2 w-2 rounded-full bg-amber-500" aria-hidden="true"></span><span class="text-amber-800">Plus que {{ $totalStock }} en stock</span>
                            @else
                                <span class="h-2 w-2 rounded-full bg-sage-500" aria-hidden="true"></span><span class="text-ink-900">En stock</span>
                            @endif
                        </dd>
                    </div>
                </dl>

                <form method="POST" action="{{ route('cart.store') }}" @submit.prevent="submit" class="mt-7" id="add-to-cart">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <fieldset>
                        <div class="flex items-baseline justify-between">
                            <legend class="text-sm font-semibold text-ink-900">Taille <span class="font-normal text-ink-500" x-show="size" x-cloak x-text="'· ' + size"></span></legend>
                            <span class="flex items-center gap-1.5 text-xs text-ink-500"><x-icon name="ruler" class="h-4 w-4" /> Coupe standard</span>
                        </div>
                        <div class="mt-3 grid grid-cols-4 gap-2 sm:grid-cols-5">
                            @foreach ($product->sizes as $size)
                                <label class="relative">
                                    <input type="radio" name="size" value="{{ $size->size }}" class="peer sr-only" @disabled($size->stock < 1) @change="select(@js($size->size))" :checked="size === @js($size->size)">
                                    <span class="flex h-12 items-center justify-center rounded-xl border text-sm font-medium transition peer-focus-visible:ring-2 peer-focus-visible:ring-primary-300 peer-focus-visible:ring-offset-2
                                                 {{ $size->stock < 1 ? 'cursor-not-allowed border-dashed border-ink-200 bg-transparent text-ink-300 line-through' : 'cursor-pointer border-ink-200 bg-white text-ink-800 hover:border-ink-500' }}"
                                          :class="size === @js($size->size) ? '!border-ink-900 !bg-ink-900 !text-white' : ''">
                                        {{ $size->size }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        <p class="mt-2 min-h-5 text-sm" aria-live="polite">
                            <template x-if="size && stock > 0 && stock <= {{ $low }}"><span class="font-medium text-amber-800" x-text="'Plus que ' + stock + ' pièce(s) dans cette taille'"></span></template>
                            <template x-if="size && stock > {{ $low }}"><span class="text-sage-700">Disponible dans cette taille</span></template>
                        </p>
                    </fieldset>

                    <div class="mt-4 flex items-stretch gap-3">
                        <div class="flex items-center rounded-full border border-ink-200 bg-white" role="group" aria-labelledby="qty-label">
                            <span id="qty-label" class="sr-only">Quantité</span>
                            <button type="button" @click="dec" class="flex h-12 w-11 items-center justify-center rounded-l-full text-ink-500 transition hover:text-ink-900 disabled:opacity-40" :disabled="quantity <= 1" aria-label="Diminuer"><x-icon name="minus" class="h-4 w-4" /></button>
                            <input type="number" name="quantity" x-model.number="quantity" min="1" :max="maxQty" value="1" class="w-10 border-0 bg-transparent p-0 text-center font-semibold tabular-nums focus:ring-0" aria-label="Quantité">
                            <button type="button" @click="inc" class="flex h-12 w-11 items-center justify-center rounded-r-full text-ink-500 transition hover:text-ink-900 disabled:opacity-40" :disabled="quantity >= maxQty" aria-label="Augmenter"><x-icon name="plus" class="h-4 w-4" /></button>
                        </div>
                        <x-button variant="primary" size="lg" class="flex-1" ::disabled="loading || {{ $soldOut ? 'true' : 'false' }}" icon="bag">
                            <span x-text="loading ? 'Ajout…' : '{{ $soldOut ? 'Indisponible' : 'Ajouter au panier' }}'">{{ $soldOut ? 'Indisponible' : 'Ajouter au panier' }}</span>
                        </x-button>
                    </div>
                    <p x-show="error" x-text="error" x-cloak class="form-error mt-3" role="alert"></p>
                    @error('size')<p class="form-error mt-3">{{ $message }}</p>@enderror
                </form>

                <ul class="mt-7 grid grid-cols-3 gap-2 text-center text-xs text-ink-600">
                    <li class="rounded-2xl bg-white px-2 py-4 shadow-ring"><x-icon name="truck" class="mx-auto h-5 w-5 text-primary-600" /><span class="mt-2 block">Offerte dès {{ format_mad(config('shop.free_shipping_threshold')) }}</span></li>
                    <li class="rounded-2xl bg-white px-2 py-4 shadow-ring"><x-icon name="cash" class="mx-auto h-5 w-5 text-primary-600" /><span class="mt-2 block">Paiement à la livraison</span></li>
                    <li class="rounded-2xl bg-white px-2 py-4 shadow-ring"><x-icon name="return" class="mx-auto h-5 w-5 text-primary-600" /><span class="mt-2 block">Échange sous 7 jours</span></li>
                </ul>

                {{-- Informations détaillées --}}
                <div class="mt-8 divide-y divide-ink-100 border-y border-ink-100">
                    @if ($product->description)
                        <details class="group py-5" open>
                            <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-semibold text-ink-900 [&::-webkit-details-marker]:hidden">
                                Description <x-icon name="chevron-down" class="h-4 w-4 text-ink-500 transition group-open:rotate-180" />
                            </summary>
                            <div class="prose-cosy mt-3 text-[0.95rem]">{!! nl2br(e($product->description)) !!}</div>
                        </details>
                    @endif
                    <details class="group py-5">
                        <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-semibold text-ink-900 [&::-webkit-details-marker]:hidden">
                            Livraison & paiement <x-icon name="chevron-down" class="h-4 w-4 text-ink-500 transition group-open:rotate-180" />
                        </summary>
                        <div class="mt-3 space-y-2 text-[0.95rem] leading-relaxed text-ink-600">
                            <p>Livraison partout au Maroc pour {{ format_mad(config('shop.shipping_fee')) }}, offerte dès {{ format_mad(config('shop.free_shipping_threshold')) }} d'achat.</p>
                            <p>Vous réglez en espèces à la réception de votre colis. Suivez votre commande à tout moment depuis la page <a href="{{ route('tracking.index') }}" class="link">Suivre ma commande</a>.</p>
                        </div>
                    </details>
                    <details class="group py-5">
                        <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-semibold text-ink-900 [&::-webkit-details-marker]:hidden">
                            Échanges & entretien <x-icon name="chevron-down" class="h-4 w-4 text-ink-500 transition group-open:rotate-180" />
                        </summary>
                        <div class="mt-3 space-y-2 text-[0.95rem] leading-relaxed text-ink-600">
                            <p>Un souci de taille ? L'échange est possible sous 7 jours, article non porté et dans son emballage d'origine.</p>
                            <p>Lavage délicat à 30 °C, sur l'envers. Séchage à plat pour préserver la douceur de la matière.</p>
                        </div>
                    </details>
                </div>

                {{-- Barre d'achat collante (mobile) --}}
                <div class="fixed inset-x-0 bottom-0 z-30 border-t border-ink-100 bg-cream-50/95 px-5 py-3 backdrop-blur lg:hidden">
                    <div class="flex items-center gap-4">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-xs text-ink-500">{{ $product->name }}<span x-show="size" x-cloak x-text="' · ' + size"></span></p>
                            <p class="font-semibold tabular-nums text-ink-900">{{ format_mad($product->currentPrice()) }}</p>
                        </div>
                        <button type="button" class="btn btn-md btn-primary" @click="size ? submit() : document.getElementById('add-to-cart').scrollIntoView({ behavior: 'smooth', block: 'center' }); if (! size) error = 'Veuillez choisir une taille.'" :disabled="loading || {{ $soldOut ? 'true' : 'false' }}">
                            <x-icon name="bag" class="h-4 w-4" />
                            <span x-text="{{ $soldOut ? "'Indisponible'" : "loading ? 'Ajout…' : (size ? 'Ajouter' : 'Choisir une taille')" }}">{{ $soldOut ? 'Indisponible' : 'Ajouter' }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        @if ($related->isNotEmpty())
            <section class="mt-24 border-t border-ink-100 pt-16">
                @include('partials.section-heading', ['eyebrow' => 'À découvrir', 'title' => 'Vous aimerez aussi', 'text' => null, 'link' => route('shop.index', ['categorie' => $product->category->slug]), 'linkLabel' => 'Voir la catégorie'])
                <div class="grid grid-cols-2 gap-x-4 gap-y-10 sm:gap-x-6 lg:grid-cols-4">
                    @foreach ($related as $item)
                        <x-product-card :product="$item" data-reveal style="--reveal-delay: {{ $loop->index * 80 }}ms" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
