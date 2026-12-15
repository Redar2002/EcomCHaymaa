<x-app-layout title="Homewear & loungewear au Maroc">
    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-primary-50 via-sand-100 to-rose-100"></div>
        <div class="absolute -right-24 top-10 h-80 w-80 rounded-full bg-rose-200/60 blur-2xl"></div>
        <div class="absolute -left-24 bottom-0 h-72 w-72 rounded-full bg-primary-200/50 blur-2xl"></div>
        <div class="container-page relative grid items-center gap-10 py-14 md:grid-cols-2 md:py-24">
            <div class="animate-fade-up">
                <x-badge color="rose" class="mb-5 bg-white/80 px-3 py-1">Nouvelle collection cocooning</x-badge>
                <h1 class="font-display text-4xl font-semibold leading-tight sm:text-5xl lg:text-6xl">
                    Le confort <span class="bg-brand-gradient bg-clip-text text-transparent">à la maison</span>
                </h1>
                <p class="mt-5 max-w-lg text-lg text-sand-700">Pyjamas, ensembles d'intérieur, peignoirs et chaussons tout doux pour femmes, hommes et enfants. Livrés chez vous, partout au Maroc.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <x-button :href="route('shop.index')" variant="gradient" size="lg" icon="bag">Découvrir la boutique</x-button>
                    <x-button :href="route('shop.index', ['promo' => 1])" variant="secondary" size="lg">Voir les promos</x-button>
                </div>
            </div>
            <div class="relative hidden md:block">
                <div class="grid grid-cols-2 gap-4">
                    @foreach ($popularProducts->take(4) as $i => $p)
                        <a href="{{ route('products.show', $p) }}" class="block overflow-hidden rounded-4xl shadow-cosy transition hover:-translate-y-1 {{ $i % 2 ? 'mt-10' : '' }}">
                            <img src="{{ $p->imageUrl() }}" alt="{{ $p->name }}" class="aspect-[4/5] w-full object-cover">
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Avantages --}}
    <section class="container-page -mt-4 relative z-10">
        <div class="grid grid-cols-2 gap-3 rounded-4xl bg-white p-4 shadow-soft sm:gap-6 sm:p-8 lg:grid-cols-4">
            @foreach ([
                ['truck', 'Livraison partout au Maroc', 'Offerte dès '.format_mad(config('shop.free_shipping_threshold'))],
                ['cash', 'Paiement à la livraison', 'Réglez en espèces à réception'],
                ['return', 'Retours faciles', 'Échange sous 7 jours'],
                ['heart', 'Matières douces', 'Coton, satin, velours, polaire'],
            ] as [$icon, $title, $text])
                <div class="flex flex-col items-center gap-2 text-center sm:flex-row sm:text-left">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-primary-50 text-primary-600"><x-icon :name="$icon" class="h-6 w-6" /></span>
                    <div>
                        <p class="text-sm font-semibold text-sand-900">{{ $title }}</p>
                        <p class="text-xs text-sand-600">{{ $text }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Catégories --}}
    @if ($featuredCategories->isNotEmpty())
        <section class="container-page mt-20">
            <div class="mb-8 flex items-end justify-between gap-4">
                <div>
                    <h2 class="section-title">Nos univers douceur</h2>
                    <p class="mt-2 text-sand-600">Trouvez la pièce cosy qu'il vous faut.</p>
                </div>
                <a href="{{ route('shop.index') }}" class="link hidden text-sm sm:inline">Tout voir</a>
            </div>
            <div class="grid grid-cols-2 gap-4 md:grid-cols-3">
                @foreach ($featuredCategories as $category)
                    <a href="{{ route('shop.index', ['categorie' => $category->slug]) }}" class="group relative overflow-hidden rounded-3xl bg-white shadow-soft">
                        @if ($category->imageUrl())
                            <img src="{{ $category->imageUrl() }}" alt="" loading="lazy" class="aspect-square w-full object-cover transition duration-500 group-hover:scale-105 sm:aspect-[4/3]">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-sand-900/70 via-sand-900/10 to-transparent"></div>
                        <div class="absolute inset-x-0 bottom-0 p-4 text-white sm:p-5">
                            <h3 class="font-display text-base font-semibold text-white sm:text-lg">{{ $category->name }}</h3>
                            <p class="text-xs text-white/80">{{ $category->products_count }} article{{ $category->products_count > 1 ? 's' : '' }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Produits populaires --}}
    @if ($popularProducts->isNotEmpty())
        <section class="container-page mt-20">
            <div class="mb-8 flex items-end justify-between gap-4">
                <div>
                    <h2 class="section-title">Les plus aimés</h2>
                    <p class="mt-2 text-sand-600">Nos best-sellers, choisis par la communauté @bz.homewear.</p>
                </div>
                <a href="{{ route('shop.index') }}" class="link hidden text-sm sm:inline">Voir la boutique</a>
            </div>
            <div class="grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
                @foreach ($popularProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Bannière promo --}}
    <section class="container-page mt-20">
        <div class="relative overflow-hidden rounded-4xl bg-brand-gradient px-6 py-12 text-white sm:px-12">
            <div class="absolute -right-10 -top-10 h-64 w-64 rounded-full bg-white/10"></div>
            <div class="absolute bottom-0 right-1/3 h-40 w-40 rounded-full bg-white/10"></div>
            <div class="relative grid items-center gap-8 md:grid-cols-2">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-widest text-white/80">Offre douceur</p>
                    <h2 class="mt-2 font-display text-3xl font-semibold text-white sm:text-4xl">Jusqu'à -20 % sur une sélection cosy</h2>
                    <p class="mt-3 max-w-md text-white/90">Profitez de nos prix doux sur les pyjamas, peignoirs et ensembles. Livraison offerte dès {{ format_mad(config('shop.free_shipping_threshold')) }}.</p>
                    <x-button :href="route('shop.index', ['promo' => 1])" variant="white" size="lg" class="mt-6" icon="tag">J'en profite</x-button>
                </div>
                @if ($saleProduct)
                    <a href="{{ route('products.show', $saleProduct) }}" class="mx-auto flex w-full max-w-sm items-center gap-4 rounded-3xl bg-white/15 p-4 backdrop-blur transition hover:bg-white/25">
                        <img src="{{ $saleProduct->imageUrl() }}" alt="{{ $saleProduct->name }}" class="h-28 w-24 rounded-2xl object-cover">
                        <div>
                            <p class="font-display font-semibold">{{ $saleProduct->name }}</p>
                            <p class="mt-1 text-lg font-bold">{{ format_mad($saleProduct->currentPrice()) }}</p>
                            <p class="text-sm text-white/80 line-through">{{ format_mad($saleProduct->price) }}</p>
                        </div>
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Nouveautés --}}
    @if ($newProducts->isNotEmpty())
        <section class="container-page mt-20">
            <div class="mb-8 flex items-end justify-between gap-4">
                <div>
                    <h2 class="section-title">Nouveautés</h2>
                    <p class="mt-2 text-sand-600">Les dernières pièces arrivées dans notre cocon.</p>
                </div>
                <a href="{{ route('shop.index', ['tri' => 'nouveautes']) }}" class="link hidden text-sm sm:inline">Toutes les nouveautés</a>
            </div>
            <div class="grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
                @foreach ($newProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </section>
    @endif

    @include('partials.newsletter')
</x-app-layout>
