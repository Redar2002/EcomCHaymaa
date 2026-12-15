<div class="bg-brand-gradient py-2 text-center text-xs font-medium text-white sm:text-sm">
    Livraison offerte dès {{ format_mad(config('shop.free_shipping_threshold')) }} · Paiement à la livraison partout au Maroc
</div>
<header x-data="{ menu: false, search: false }" class="sticky top-0 z-40 border-b border-sand-200/70 bg-sand-50/90 backdrop-blur">
    <div class="container-page flex h-16 items-center gap-4">
        <button type="button" class="-ml-2 rounded-full p-2 lg:hidden" @click="menu = true" aria-label="Ouvrir le menu">
            <x-icon name="menu" class="h-6 w-6" />
        </button>

        <a href="{{ route('home') }}" class="shrink-0" aria-label="BZ Homewear — accueil"><x-logo /></a>

        <nav class="ml-6 hidden items-center gap-1 lg:flex" aria-label="Navigation principale">
            <a href="{{ route('shop.index') }}" class="rounded-full px-3 py-2 text-sm font-medium hover:bg-primary-50 hover:text-primary-600 {{ request()->routeIs('shop.index') && ! request('segment') ? 'text-primary-600' : '' }}">Boutique</a>
            @foreach (\App\Enums\Segment::cases() as $segment)
                <a href="{{ route('shop.index', ['segment' => $segment->value]) }}" class="rounded-full px-3 py-2 text-sm font-medium hover:bg-primary-50 hover:text-primary-600 {{ request('segment') === $segment->value ? 'text-primary-600' : '' }}">{{ $segment->label() }}</a>
            @endforeach
            <a href="{{ route('shop.index', ['promo' => 1]) }}" class="rounded-full px-3 py-2 text-sm font-semibold text-primary-600 hover:bg-primary-50">Promos</a>
        </nav>

        <div class="ml-auto flex items-center gap-1">
            <form action="{{ route('shop.index') }}" method="GET" role="search" class="hidden md:block">
                <label for="header-search" class="sr-only">Rechercher un produit</label>
                <div class="relative">
                    <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-sand-500" />
                    <input id="header-search" name="q" type="search" value="{{ request('q') }}" placeholder="Rechercher…"
                           class="w-48 rounded-full border-sand-300 bg-white py-2 pl-9 pr-3 text-sm focus:w-64 focus:border-primary-400 focus:ring-primary-300 lg:w-56">
                </div>
            </form>
            <button type="button" class="rounded-full p-2 md:hidden" @click="search = !search" aria-label="Rechercher"><x-icon name="search" class="h-6 w-6" /></button>

            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="rounded-full p-2 hover:bg-primary-50 hover:text-primary-600" title="Mon compte" aria-label="Mon compte"><x-icon name="user" class="h-6 w-6" /></a>
            @else
                <a href="{{ route('login') }}" class="rounded-full p-2 hover:bg-primary-50 hover:text-primary-600" title="Se connecter" aria-label="Se connecter"><x-icon name="user" class="h-6 w-6" /></a>
            @endauth

            <a href="{{ route('cart.index') }}" class="relative rounded-full p-2 hover:bg-primary-50 hover:text-primary-600" aria-label="Panier">
                <x-icon name="bag" class="h-6 w-6" />
                <span x-cloak x-show="$store.cart.count > 0" x-text="$store.cart.count"
                      class="absolute -right-0.5 -top-0.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-primary-500 px-1 text-[11px] font-bold text-white">{{ $cartCount ?: '' }}</span>
            </a>
        </div>
    </div>

    <div x-show="search" x-cloak x-transition class="border-t border-sand-200 px-4 py-3 md:hidden">
        <form action="{{ route('shop.index') }}" method="GET" role="search">
            <input name="q" type="search" value="{{ request('q') }}" placeholder="Rechercher un produit…" class="form-control" aria-label="Rechercher un produit">
        </form>
    </div>

    {{-- Menu mobile --}}
    <div x-show="menu" x-cloak class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true">
        <div x-show="menu" x-transition.opacity class="absolute inset-0 bg-sand-900/40" @click="menu = false"></div>
        <nav x-show="menu" x-transition:enter="transition duration-300" x-transition:enter-start="-translate-x-full" x-transition:leave="transition duration-200" x-transition:leave-end="-translate-x-full"
             class="absolute inset-y-0 left-0 flex w-80 max-w-[85%] flex-col gap-1 overflow-y-auto bg-sand-50 p-6 shadow-cosy">
            <div class="mb-6 flex items-center justify-between">
                <x-logo />
                <button type="button" @click="menu = false" class="rounded-full p-2" aria-label="Fermer le menu"><x-icon name="x" class="h-6 w-6" /></button>
            </div>
            <a href="{{ route('shop.index') }}" class="rounded-2xl px-4 py-3 font-medium hover:bg-primary-50">Toute la boutique</a>
            @foreach (\App\Enums\Segment::cases() as $segment)
                <a href="{{ route('shop.index', ['segment' => $segment->value]) }}" class="rounded-2xl px-4 py-3 font-medium hover:bg-primary-50">{{ $segment->label() }}</a>
            @endforeach
            <a href="{{ route('shop.index', ['promo' => 1]) }}" class="rounded-2xl px-4 py-3 font-semibold text-primary-600 hover:bg-primary-50">Promotions</a>
            <p class="mt-4 px-4 text-xs font-semibold uppercase tracking-wider text-sand-500">Catégories</p>
            @foreach ($navCategories as $cat)
                <a href="{{ route('shop.index', ['categorie' => $cat->slug]) }}" class="rounded-2xl px-4 py-2 text-sm hover:bg-primary-50">{{ $cat->name }}</a>
            @endforeach
            <div class="mt-auto space-y-1 border-t border-sand-200 pt-4 text-sm">
                <a href="{{ route('tracking.index') }}" class="block rounded-2xl px-4 py-2 hover:bg-primary-50">Suivre ma commande</a>
                <a href="{{ route('contact') }}" class="block rounded-2xl px-4 py-2 hover:bg-primary-50">Contact</a>
            </div>
        </nav>
    </div>
</header>
