<x-app-layout title="Homewear & loungewear au Maroc">
    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="container-page grid items-center gap-10 pb-16 pt-8 lg:grid-cols-[1.05fr_1fr] lg:gap-16 lg:pb-24 lg:pt-12">
            <div class="order-2 max-w-xl animate-fade-up lg:order-1">
                <p class="eyebrow">Nouvelle collection · Automne–Hiver</p>
                <h1 class="display-title mt-5 text-balance">Le confort à la maison, <span class="italic text-primary-700">avec élégance</span></h1>
                <p class="lead mt-6 max-w-lg">Pyjamas, ensembles d'intérieur, peignoirs et chaussons en matières douces, pensés pour les femmes, les hommes et les enfants.</p>
                <div class="mt-9 flex flex-wrap items-center gap-3">
                    <x-button :href="route('shop.index')" size="lg" icon-right="arrow-right" class="group">Découvrir la collection</x-button>
                    <x-button :href="route('shop.index', ['tri' => 'nouveautes'])" variant="ghost" size="lg">Voir les nouveautés</x-button>
                </div>
                <dl class="mt-12 grid max-w-md grid-cols-3 gap-6 border-t border-ink-100 pt-6">
                    <div><dt class="text-xs text-ink-500">Livraison</dt><dd class="mt-1 text-sm font-medium text-ink-900">Tout le Maroc</dd></div>
                    <div><dt class="text-xs text-ink-500">Paiement</dt><dd class="mt-1 text-sm font-medium text-ink-900">À la livraison</dd></div>
                    <div><dt class="text-xs text-ink-500">Échange</dt><dd class="mt-1 text-sm font-medium text-ink-900">Sous 7 jours</dd></div>
                </dl>
            </div>
            <div class="relative order-1 animate-fade-in lg:order-2">
                <div class="absolute -left-6 bottom-10 hidden h-40 w-40 rounded-full bg-sage-200/70 lg:block" aria-hidden="true"></div>
                <div class="relative mx-auto aspect-[4/5] max-w-md overflow-hidden rounded-t-[999px] rounded-b-3xl bg-sand-100 shadow-lift sm:max-w-lg lg:max-w-none">
                    <img src="{{ asset(config('shop.hero_image')) }}" alt="Intérieur chaleureux avec fauteuil, plaid et pile de pyjamas pliés" class="h-full w-full object-cover" fetchpriority="high">
                </div>
                @if ($popularProducts->isNotEmpty())
                    @php $spot = $popularProducts->first(); @endphp
                    <a href="{{ route('products.show', $spot) }}" class="absolute -bottom-6 right-2 flex w-64 items-center gap-3 rounded-2xl bg-white/95 p-3 shadow-lift backdrop-blur transition hover:-translate-y-0.5 sm:right-6 lg:-left-10 lg:right-auto">
                        <img src="{{ $spot->imageUrl() }}" alt="" class="h-16 w-14 rounded-lg object-cover">
                        <span class="min-w-0">
                            <span class="block text-2xs font-semibold uppercase tracking-wider text-camel-700">Coup de cœur</span>
                            <span class="block truncate text-sm font-medium text-ink-900">{{ $spot->name }}</span>
                            <span class="block text-sm text-ink-600">{{ format_mad($spot->currentPrice()) }}</span>
                        </span>
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Catégories --}}
    @if ($featuredCategories->isNotEmpty())
        <section class="section bg-cream-200/60">
            <div class="container-page">
                @include('partials.section-heading', ['eyebrow' => 'Nos univers', 'title' => 'Une pièce douce pour chaque moment', 'link' => route('shop.index'), 'linkLabel' => 'Toute la collection'])
                <div class="-mx-5 flex snap-x snap-mandatory gap-4 overflow-x-auto px-5 pb-2 scrollbar-none sm:mx-0 sm:grid sm:grid-cols-3 sm:gap-6 sm:overflow-visible sm:px-0">
                    @foreach ($featuredCategories as $category)
                        <a href="{{ route('shop.index', ['categorie' => $category->slug]) }}" class="group w-[68%] shrink-0 snap-start sm:w-auto">
                            <div class="aspect-[4/5] overflow-hidden rounded-2xl bg-sand-100 sm:aspect-square lg:aspect-[5/4]">
                                @if ($category->imageUrl())
                                    <img src="{{ $category->imageUrl() }}" alt="" loading="lazy" class="img-zoom h-full w-full object-cover">
                                @endif
                            </div>
                            <div class="mt-4 flex items-center justify-between gap-3">
                                <div>
                                    <h3 class="font-sans text-[0.9375rem] font-medium text-ink-900">{{ $category->name }}</h3>
                                    <p class="text-xs text-ink-500">{{ $category->products_count }} article{{ $category->products_count > 1 ? 's' : '' }}</p>
                                </div>
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-ink-200 text-ink-700 transition group-hover:border-ink-900 group-hover:bg-ink-900 group-hover:text-white">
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
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Bannière promotionnelle --}}
    <section class="container-page" aria-labelledby="promo-title">
        <div class="grid overflow-hidden rounded-3xl bg-sand-100 lg:grid-cols-2">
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

    {{-- Nouveautés --}}
    @if ($newProducts->isNotEmpty())
        <section class="section">
            <div class="container-page">
                @include('partials.section-heading', ['eyebrow' => 'Fraîchement arrivés', 'title' => 'Nouveautés', 'link' => route('shop.index', ['tri' => 'nouveautes']), 'linkLabel' => 'Toutes les nouveautés'])
                <div class="grid grid-cols-2 gap-x-4 gap-y-10 sm:gap-x-6 lg:grid-cols-4">
                    @foreach ($newProducts as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Avantages --}}
    <section class="border-y border-ink-100 bg-white" aria-label="Nos engagements">
        <div class="container-page grid grid-cols-2 gap-x-6 gap-y-10 py-14 lg:grid-cols-4">
            @foreach ([
                ['truck', 'Livraison partout au Maroc', 'Offerte dès '.format_mad(config('shop.free_shipping_threshold')).', sinon '.format_mad(config('shop.shipping_fee')).'.'],
                ['cash', 'Paiement à la livraison', 'Réglez en espèces à réception de votre colis.'],
                ['return', 'Échange sous 7 jours', 'Une taille à ajuster ? On s\'en occupe.'],
                ['leaf', 'Matières douces', 'Coton, satin, velours, viscose et polaire.'],
            ] as [$icon, $title, $text])
                <div class="flex flex-col items-start">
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
