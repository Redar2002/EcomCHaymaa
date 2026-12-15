<x-app-layout title="Homewear & loungewear au Maroc">
    {{-- ═══ Hero immersif : vêtements flottants ═══ --}}
    @if (! empty($heroItems))
        @php
            $count = str_pad((string) count($heroItems), 2, '0', STR_PAD_LEFT);
            $low = (int) config('shop.low_stock_threshold');
        @endphp
        <section class="hero-stage relative isolate overflow-hidden" aria-label="La collection BZ Homewear"
                 x-data="garmentStage(@js($heroItems))"
                 @keydown.escape.window="close()" @keydown.arrow-right="rotate(1)" @keydown.arrow-left="rotate(-1)">
            <div class="relative h-[calc(100svh-var(--bz-header-h)-var(--bz-topbar-h))] min-h-[640px] max-h-[1100px]">
                {{-- Typographie géante en fond --}}
                <p aria-hidden="true" class="hero-backdrop pointer-events-none absolute inset-x-0 top-[12%] select-none text-center font-display font-semibold uppercase leading-[0.8] tracking-[-0.045em] text-sand-200/60 transition-opacity duration-700 sm:top-[9%]"
                   :class="selected !== null && 'opacity-40'">Home<br>Comfort</p>

                {{-- Sol --}}
                <div aria-hidden="true" class="pointer-events-none absolute bottom-[38%] left-1/2 h-14 w-[80%] -translate-x-1/2 rounded-[50%] bg-[radial-gradient(closest-side,rgba(23,23,23,.09),transparent)] sm:bottom-[27%] sm:w-[58%]"></div>

                {{-- Légendes éditoriales --}}
                <div class="container-page pointer-events-none absolute inset-x-0 top-6 z-[150] flex justify-between text-2xs font-semibold uppercase tracking-eyebrow text-ink-500 transition-opacity duration-500" :class="selected !== null && 'opacity-0'">
                    <span>Collection 2026 — Automne / Hiver</span>
                    <span class="hidden sm:inline">Pyjamas · Ensembles · Peignoirs · Chaussons</span>
                </div>
                <span aria-hidden="true" class="pointer-events-none absolute left-4 top-1/2 z-[150] hidden origin-center -translate-x-1/2 -translate-y-1/2 -rotate-90 whitespace-nowrap text-2xs font-semibold uppercase tracking-eyebrow text-ink-400 xl:left-8 lg:block">Matières douces · Coupes confortables</span>
                <span aria-hidden="true" class="pointer-events-none absolute right-4 top-1/2 z-[150] hidden translate-x-1/2 -translate-y-1/2 rotate-90 whitespace-nowrap text-2xs font-semibold uppercase tracking-eyebrow text-ink-400 xl:right-8 lg:block">Glisser pour explorer ⟷</span>

                {{-- Scène : les pièces tournent sur une ellipse --}}
                <div x-ref="stage" class="absolute inset-0 touch-pan-y select-none" :class="dragging ? 'cursor-grabbing' : (selected === null ? 'cursor-grab' : '')"
                     @pointerdown="down($event)" @pointermove.window="move($event)" @pointerup.window="up()" @pointercancel.window="up()"
                     @click.self="close()">
                    @foreach ($heroItems as $i => $item)
                        <button type="button" data-garment class="garment group absolute left-1/2 top-[41%] w-[clamp(150px,47vw,240px)] sm:top-[43%] sm:w-[clamp(170px,19vw,400px)]"
                                @click="pick({{ $i }})" @mouseenter="hovered = {{ $i }}" @mouseleave="hovered = null" @focus="hovered = {{ $i }}" @blur="hovered = null"
                                aria-label="Découvrir {{ $item['name'] }} — {{ $item['price'] }}">
                            <span class="block aspect-[27/34] {{ $item['photo'] ? 'garment-photo overflow-hidden rounded-[1.25rem] bg-cream-200' : '' }}">
                                <img src="{{ $item['images'][0] }}" alt="" draggable="false" class="h-full w-full {{ $item['photo'] ? 'object-cover' : 'object-contain' }}" @if ($i < 3) fetchpriority="high" @else loading="lazy" @endif>
                            </span>
                            <span class="pointer-events-none absolute -bottom-7 left-1/2 flex -translate-x-1/2 items-center gap-2 whitespace-nowrap text-2xs font-semibold uppercase tracking-eyebrow text-ink-700 transition duration-300"
                                  :class="hovered === {{ $i }} && selected === null && ! dragging ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-1'">
                                <span class="text-primary-700">{{ $item['index'] }}</span> {{ $item['name'] }}
                            </span>
                        </button>
                    @endforeach
                </div>

                {{-- Accroche + navigation --}}
                <div class="container-page pointer-events-none absolute inset-x-0 bottom-8 z-[150] flex items-end justify-between gap-8 transition-all duration-500 ease-soft sm:bottom-10"
                     :class="selected !== null && 'translate-y-4 opacity-0 invisible'">
                    <div class="pointer-events-auto max-w-[44rem]">
                        <p class="eyebrow">Homewear · Femme, Homme, Enfant</p>
                        <h1 class="mt-3 font-display text-[2.1rem] font-medium leading-[1.04] tracking-tight text-ink-900 sm:text-5xl lg:text-[3.25rem]">Le confort à la maison, <span class="text-primary-700">avec élégance</span></h1>
                        <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-3">
                            <x-button :href="route('shop.index')" size="lg" icon-right="arrow-right">Découvrir la collection</x-button>
                            <span class="hidden text-sm text-ink-500 sm:inline">Cliquez sur une pièce pour la découvrir</span>
                        </div>
                    </div>
                    <div class="pointer-events-auto hidden shrink-0 flex-col items-end gap-3 md:flex">
                        <p class="font-display text-sm tabular-nums text-ink-900"><span x-text="items[front]?.index">01</span> <span class="text-ink-400">/ {{ $count }}</span></p>
                        <p class="max-w-[14rem] truncate text-right text-sm text-ink-600" x-text="items[front]?.name">{{ $heroItems[0]['name'] }}</p>
                        <div class="flex gap-2">
                            <button type="button" class="btn-icon border border-line bg-cream-50 hover:border-ink-900" @click="rotate(-1)" aria-label="Pièce précédente"><x-icon name="arrow-left" class="h-4 w-4" /></button>
                            <button type="button" class="btn-icon border border-line bg-cream-50 hover:border-ink-900" @click="rotate(1)" aria-label="Pièce suivante"><x-icon name="arrow-right" class="h-4 w-4" /></button>
                        </div>
                    </div>
                </div>

                {{-- Présentation de la pièce sélectionnée --}}
                <div x-show="selected !== null" x-cloak
                     x-transition:enter="transition duration-500 ease-soft" x-transition:enter-start="opacity-0"
                     x-transition:leave="transition duration-200" x-transition:leave-end="opacity-0"
                     class="hero-panel absolute inset-x-0 bottom-0 z-[210] max-h-[60%] overflow-y-auto rounded-t-3xl bg-cream-50/95 px-5 pb-6 pt-5 shadow-lift backdrop-blur-md md:inset-x-auto md:bottom-auto md:right-8 lg:right-12 2xl:right-[max(4rem,calc((100vw-1680px)/2+4rem))] md:top-1/2 md:max-h-[92%] md:w-[24rem] md:-translate-y-1/2 md:rounded-2xl md:bg-cream-50/80 md:p-8 lg:w-[26rem]"
                     role="dialog" aria-labelledby="hero-panel-title">
                    <template x-if="current">
                        <div class="hero-panel-inner">
                            <div class="flex items-start justify-between gap-4">
                                <p class="eyebrow pt-1.5"><span class="text-primary-700" x-text="current.index"></span> · <span x-text="current.category"></span> · <span x-text="current.segment"></span></p>
                                <button type="button" class="btn-icon -mr-2 -mt-1 shrink-0 border border-line bg-white" @click="close()" aria-label="Fermer la présentation"><x-icon name="x" class="h-4 w-4" /></button>
                            </div>
                            <h2 id="hero-panel-title" x-ref="panelTitle" tabindex="-1" class="mt-3 font-display text-[1.75rem] font-medium leading-tight tracking-tight text-ink-900 outline-none sm:text-[2rem]" x-text="current.name"></h2>
                            <p class="mt-3 text-[0.9375rem] leading-relaxed text-ink-600" x-text="current.excerpt"></p>

                            <div class="mt-5 flex flex-wrap items-baseline gap-x-3 gap-y-1">
                                <span class="font-display text-2xl font-medium tabular-nums" :class="current.oldPrice ? 'text-primary-700' : 'text-ink-900'" x-text="current.price"></span>
                                <template x-if="current.oldPrice"><span class="text-sm tabular-nums text-ink-400 line-through" x-text="current.oldPrice"></span></template>
                                <template x-if="current.discount"><span class="rounded-full bg-sage-100 px-2.5 py-0.5 text-2xs font-semibold text-sage-700" x-text="'−' + current.discount + ' %'"></span></template>
                            </div>

                            <template x-if="current.images.length > 1">
                                <div class="mt-6">
                                    <p class="text-xs font-medium text-ink-500">Visuels</p>
                                    <div class="mt-2 flex gap-2">
                                        <template x-for="(src, j) in current.images" :key="j">
                                            <button type="button" @click="showView(j)" class="h-14 w-12 overflow-hidden rounded-lg bg-cream-200 transition" :class="! current.photo && 'p-1'"
                                                    :class="view === j ? 'ring-2 ring-ink-900 ring-offset-2 ring-offset-cream-50' : 'opacity-70 hover:opacity-100'"
                                                    :aria-label="'Visuel ' + (j + 1)" :aria-pressed="view === j">
                                                <img :src="src" alt="" class="h-full w-full" :class="current.photo ? 'object-cover' : 'object-contain'">
                                            </button>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            <div class="mt-6">
                                <div class="flex items-baseline justify-between">
                                    <p class="text-xs font-medium text-ink-500" id="hero-size-label">Taille</p>
                                    <p class="text-xs" aria-live="polite">
                                        <span x-show="size && sizeStock > 0 && sizeStock <= {{ $low }}" class="font-medium text-amber-800" x-text="'Plus que ' + sizeStock + ' en stock'"></span>
                                        <span x-show="size && sizeStock > {{ $low }}" class="text-sage-700">En stock</span>
                                        <span x-show="! size" class="text-ink-500" x-text="current.stock > 0 ? 'Disponible' : 'Épuisé'"></span>
                                    </p>
                                </div>
                                <div class="mt-2 flex flex-wrap gap-2" role="radiogroup" aria-labelledby="hero-size-label">
                                    <template x-for="s in current.sizes" :key="s.size">
                                        <button type="button" role="radio" :aria-checked="size === s.size" :disabled="s.stock < 1" @click="size = s.size; error = null"
                                                class="flex h-10 min-w-11 items-center justify-center rounded-lg border px-3 text-sm font-medium transition disabled:cursor-not-allowed disabled:border-dashed disabled:text-ink-300 disabled:line-through"
                                                :class="size === s.size ? 'border-ink-900 bg-ink-900 text-white' : 'border-line bg-white text-ink-800 hover:border-ink-500'"
                                                x-text="s.size"></button>
                                    </template>
                                </div>
                            </div>

                            <p x-show="error" x-text="error" class="form-error mt-3" role="alert"></p>

                            <div class="mt-6 space-y-3">
                                <button type="button" class="btn btn-lg btn-primary w-full" @click="add()" :disabled="loading || current.stock < 1">
                                    <x-icon name="bag" class="h-4 w-4" />
                                    <span x-text="loading ? 'Ajout…' : (current.stock < 1 ? 'Épuisé' : 'Ajouter au panier')">Ajouter au panier</span>
                                </button>
                                <a :href="current.url" class="link-quiet flex items-center justify-center gap-2 text-sm">Voir la fiche produit <x-icon name="arrow-right" class="h-4 w-4" /></a>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </section>
    @else
        {{-- Repli si aucun produit n'est encore disponible --}}
        <section class="container-page flex min-h-[70vh] flex-col items-start justify-center py-16">
            <p class="eyebrow">Homewear · Femme, Homme, Enfant</p>
            <h1 class="display-title mt-4 max-w-3xl">Le confort à la maison, <span class="text-primary-700">avec élégance</span></h1>
            <x-button :href="route('shop.index')" size="lg" icon-right="arrow-right" class="mt-8">Découvrir la collection</x-button>
        </section>
    @endif

    {{-- Catégories --}}
    @if ($featuredCategories->isNotEmpty())
        <section class="section bg-cream-200/60">
            <div class="container-page">
                @include('partials.section-heading', ['eyebrow' => 'Nos univers', 'title' => 'Une pièce douce pour chaque moment', 'link' => route('shop.index'), 'linkLabel' => 'Toute la collection'])
                <div class="-mx-5 flex snap-x snap-mandatory gap-4 overflow-x-auto px-5 pb-2 scrollbar-none sm:mx-0 sm:grid sm:grid-cols-3 sm:gap-5 sm:overflow-visible sm:px-0 lg:grid-cols-6">
                    @foreach ($featuredCategories as $category)
                        <a href="{{ route('shop.index', ['categorie' => $category->slug]) }}" class="group w-[44%] shrink-0 snap-start sm:w-auto" data-reveal style="--reveal-delay: {{ $loop->index * 70 }}ms">
                            <div class="aspect-[4/5] overflow-hidden rounded-xl bg-sand-100">
                                @if ($category->imageUrl())
                                    <img src="{{ $category->imageUrl() }}" alt="" loading="lazy" class="img-zoom h-full w-full object-cover">
                                @endif
                            </div>
                            <div class="mt-4 flex items-center justify-between gap-3">
                                <div>
                                    <h3 class="font-sans text-sm font-medium leading-snug text-ink-900 transition group-hover:text-primary-700">{{ $category->name }}</h3>
                                    <p class="text-xs text-ink-500">{{ $category->products_count }} article{{ $category->products_count > 1 ? 's' : '' }}</p>
                                </div>
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-ink-200 lg:hidden text-ink-700 transition group-hover:border-ink-900 group-hover:bg-ink-900 group-hover:text-white">
                                    <x-icon name="arrow-right" class="h-4 w-4" />
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Produits populaires --}}
    @if ($popularProducts->isNotEmpty())
        <section class="section">
            <div class="container-page">
                @include('partials.section-heading', ['eyebrow' => 'Best-sellers', 'title' => 'Les plus aimés', 'text' => 'Les pièces préférées de la communauté @bz.homewear.', 'link' => route('shop.index'), 'linkLabel' => 'Voir la boutique'])
                <div class="grid grid-cols-2 gap-x-4 gap-y-10 sm:gap-x-6 lg:grid-cols-4">
                    @foreach ($popularProducts as $product)
                        <x-product-card :product="$product" data-reveal style="--reveal-delay: {{ $loop->index % 4 * 80 }}ms" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Bannière promotionnelle --}}
    <section class="container-page" aria-labelledby="promo-title">
        <div class="grid overflow-hidden rounded-3xl bg-sand-100 lg:grid-cols-2" data-reveal>
            <div class="flex flex-col justify-center px-6 py-12 sm:px-12 lg:py-16">
                <p class="eyebrow">Offre douceur</p>
                <h2 id="promo-title" class="mt-4 font-display text-3xl font-medium leading-tight text-ink-900 sm:text-4xl">Jusqu'à −20 % sur une sélection cocooning</h2>
                <p class="mt-4 max-w-md text-ink-600">Pyjamas en satin, peignoirs moelleux et ensembles d'intérieur à prix doux, le temps de la saison.</p>
                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <x-button :href="route('shop.index', ['promo' => 1])" size="lg" icon-right="arrow-right" class="group">J'en profite</x-button>
                    <span class="text-sm text-ink-500">Livraison offerte dès {{ format_mad(config('shop.free_shipping_threshold')) }}</span>
                </div>
            </div>
            <div class="relative min-h-[18rem] bg-sand-200/60">
                @if ($saleProduct)
                    <img src="{{ $saleProduct->imageUrl() }}" alt="{{ $saleProduct->name }}" loading="lazy" class="absolute inset-0 h-full w-full object-cover object-[50%_35%]">
                    <a href="{{ route('products.show', $saleProduct) }}" class="absolute bottom-5 left-5 right-5 flex items-center justify-between gap-4 rounded-xl bg-white/95 px-4 py-3 shadow-soft backdrop-blur transition hover:bg-white sm:left-auto sm:w-80">
                        <span class="min-w-0">
                            <span class="block truncate text-sm font-medium text-ink-900">{{ $saleProduct->name }}</span>
                            <x-price :product="$saleProduct" size="sm" />
                        </span>
                        <x-icon name="arrow-right" class="h-4 w-4 shrink-0" />
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Avantages --}}
    <section class="border-y border-ink-100 bg-white" aria-label="Nos engagements">
        <div class="container-page grid grid-cols-2 gap-x-6 gap-y-10 py-14 lg:grid-cols-4">
            @foreach ([
                ['truck', 'Livraison partout au Maroc', 'Offerte dès '.format_mad(config('shop.free_shipping_threshold')).', sinon '.format_mad(config('shop.shipping_fee')).'.'],
                ['cash', 'Paiement à la livraison', 'Réglez en espèces à réception de votre colis.'],
                ['return', 'Échange sous 7 jours', 'Une taille à ajuster ? On s\'en occupe.'],
                ['leaf', 'Matières douces', 'Coton, satin, velours, viscose et polaire.'],
            ] as [$icon, $title, $text])
                <div class="flex flex-col items-start" data-reveal style="--reveal-delay: {{ $loop->index * 80 }}ms">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-cream-200 text-ink-900"><x-icon :name="$icon" class="h-5 w-5" /></span>
                    <h3 class="mt-4 font-sans text-[0.9375rem] font-medium text-ink-900">{{ $title }}</h3>
                    <p class="mt-1 text-sm leading-relaxed text-ink-500">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <div class="pt-20 sm:pt-24">
        @include('partials.newsletter')
    </div>
</x-app-layout>
