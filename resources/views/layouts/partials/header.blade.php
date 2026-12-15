@php
    use App\Enums\Segment;
    // Menu principal : identique sur desktop et mobile.
    $segment = request()->routeIs('shop.index') ? request('segment') : null;
    $menu = [
        ['Accueil', route('home'), request()->routeIs('home')],
        [Segment::Women->label(), route('shop.index', ['segment' => Segment::Women->value]), $segment === Segment::Women->value],
        [Segment::Men->label(), route('shop.index', ['segment' => Segment::Men->value]), $segment === Segment::Men->value],
        [Segment::Kids->label(), route('shop.index', ['segment' => Segment::Kids->value]), $segment === Segment::Kids->value],
        ['Boutique', route('shop.index'), (request()->routeIs('shop.index') && ! $segment) || request()->routeIs('products.show')],
        ['À propos', route('pages.about'), request()->routeIs('pages.about')],
        ['Contact', route('contact'), request()->routeIs('contact')],
    ];
    $accountUrl = auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard')) : route('login');
    $accountLabel = auth()->check() ? 'Mon compte' : 'Connexion';
@endphp

{{-- Bandeau d'informations (défile avec la page) --}}
<div class="bg-ink-900 text-cream/80">
    <div class="container-page flex h-[var(--bz-topbar-h)] items-center justify-center text-[0.6875rem] tracking-[0.06em] md:justify-between">
        <p class="hidden items-center gap-2 md:flex"><x-icon name="cash" class="h-3.5 w-3.5 text-sand-300" /> Paiement à la livraison partout au Maroc</p>
        <p class="text-center">Livraison offerte dès <span class="font-semibold text-sand-300">{{ format_mad(config('shop.free_shipping_threshold')) }}</span> · Échange sous 7 jours</p>
        <div class="hidden items-center gap-5 md:flex">
            <a href="{{ route('tracking.index') }}" class="transition hover:text-white">Suivre ma commande</a>
            <span class="h-3 w-px bg-cream/20" aria-hidden="true"></span>
            <a href="{{ route('pages.faq') }}" class="transition hover:text-white">Aide</a>
        </div>
    </div>
</div>

<header x-data="{ menu: false, search: false, scrolled: false }"
        x-init="scrolled = window.scrollY > 40; $watch('menu', v => document.documentElement.classList.toggle('overflow-hidden', v))"
        @scroll.window.passive="scrolled = window.scrollY > 40"
        @keydown.escape.window="search = false; menu = false"
        :class="scrolled ? 'is-scrolled bg-cream/90 shadow-[0_1px_0_rgba(23,23,23,.06),0_8px_24px_-18px_rgba(23,23,23,.25)] backdrop-blur-md' : 'bg-cream'"
        class="site-header sticky top-0 z-50 transition-[background-color,box-shadow] duration-300">
    <div class="container-page">
        {{-- Rangée principale : recherche · logo · compte / panier --}}
        <div class="header-main grid grid-cols-[1fr_auto_1fr] items-center gap-4">
            <div class="flex items-center">
                <button type="button" class="btn-icon -ml-2 lg:hidden" @click="menu = true" aria-label="Ouvrir le menu" :aria-expanded="menu" aria-controls="menu-mobile">
                    <x-icon name="menu" class="h-6 w-6" />
                </button>
                <button type="button" @click="search = !search; $nextTick(() => search && $refs.q.focus())" :aria-expanded="search"
                        class="hidden h-10 w-full max-w-[17rem] items-center gap-3 rounded-full border border-line bg-white/70 px-4 text-left text-sm text-ink-400 transition hover:border-ink-300 hover:bg-white focus-visible:ring-2 focus-visible:ring-primary-500 lg:flex">
                    <x-icon name="search" class="h-4 w-4 text-ink-500" />
                    <span class="truncate">Rechercher un article…</span>
                </button>
            </div>

            <a href="{{ route('home') }}" class="focus-ring rounded-full" aria-label="B&Z Homewear — accueil">
                <x-logo size="lg" data-logo />
            </a>

            <div class="flex items-center justify-end gap-1 lg:gap-2">
                <button type="button" class="btn-icon lg:hidden" @click="search = !search; $nextTick(() => search && $refs.q.focus())" aria-label="Rechercher" :aria-expanded="search">
                    <x-icon name="search" class="h-[1.3rem] w-[1.3rem]" />
                </button>
                <a href="{{ $accountUrl }}" class="header-action hidden sm:inline-flex" aria-label="{{ $accountLabel }}">
                    <x-icon name="user" class="h-[1.3rem] w-[1.3rem]" /><span class="hidden xl:inline">{{ $accountLabel }}</span>
                </a>
                <a href="{{ route('cart.index') }}" class="header-action relative -mr-2 lg:mr-0" data-cart-icon aria-label="Panier ({{ $cartCount }} article{{ $cartCount > 1 ? 's' : '' }})">
                    <span class="relative">
                        <x-icon name="bag" class="h-[1.3rem] w-[1.3rem]" />
                        <span x-cloak x-show="$store.cart.count > 0" x-text="$store.cart.count"
                              class="absolute -right-2 -top-1.5 flex h-[1.125rem] min-w-[1.125rem] items-center justify-center rounded-full bg-primary-500 px-1 text-[0.625rem] font-semibold tabular-nums text-white ring-2 ring-cream">{{ $cartCount ?: '' }}</span>
                    </span>
                    <span class="hidden xl:inline">Panier</span>
                </a>
            </div>
        </div>

        {{-- Rangée navigation (desktop) --}}
        <nav class="hidden h-12 items-center justify-center gap-9 border-t border-line lg:flex xl:gap-12" aria-label="Navigation principale">
            @foreach ($menu as [$label, $url, $active])
                <a href="{{ $url }}" @if ($active) aria-current="page" @endif class="nav-link {{ $active ? 'nav-link-active' : '' }}">{{ $label }}</a>
            @endforeach
        </nav>
    </div>

    {{-- Recherche --}}
    <div x-show="search" x-cloak x-transition:enter="transition ease-soft duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:leave="transition duration-150" x-transition:leave-end="opacity-0"
         class="absolute inset-x-0 top-full border-t border-line bg-cream shadow-soft" @click.outside="search = false">
        <form action="{{ route('shop.index') }}" method="GET" role="search" class="container-page flex items-center gap-3 py-5">
            <label for="header-search" class="sr-only">Rechercher un produit</label>
            <x-icon name="search" class="h-5 w-5 shrink-0 text-ink-400" />
            <input x-ref="q" id="header-search" name="q" type="search" value="{{ request('q') }}" placeholder="Pyjama satin, peignoir, chaussons…"
                   class="min-w-0 flex-1 border-0 bg-transparent px-0 font-display text-lg text-ink-900 placeholder:text-ink-400 focus:ring-0 sm:text-xl">
            <x-button size="sm">Rechercher</x-button>
        </form>
    </div>

    {{-- Menu mobile plein écran --}}
    <div id="menu-mobile" x-show="menu" x-cloak class="fixed inset-0 z-[60] flex flex-col bg-cream lg:hidden" role="dialog" aria-modal="true" aria-label="Menu"
         x-transition:enter="transition ease-soft duration-300" x-transition:enter-start="opacity-0" x-transition:leave="transition duration-200" x-transition:leave-end="opacity-0"
         x-init="$watch('menu', v => v && $nextTick(() => $el.querySelector('button').focus()))">
        <div class="container-page flex h-16 shrink-0 items-center justify-between border-b border-line">
            <x-logo size="sm" />
            <button type="button" @click="menu = false" class="btn-icon -mr-2" aria-label="Fermer le menu"><x-icon name="x" class="h-6 w-6" /></button>
        </div>
        <nav class="container-page flex flex-1 flex-col justify-center overflow-y-auto py-6" aria-label="Navigation mobile">
            <ul class="space-y-1">
                @foreach ($menu as $i => [$label, $url, $active])
                    <li class="overflow-hidden">
                        <a href="{{ $url }}" @if ($active) aria-current="page" @endif
                           class="group flex items-baseline gap-4 py-2 font-display text-[2.25rem] font-medium leading-tight tracking-tight transition-[transform,opacity] duration-500 ease-soft {{ $active ? 'text-ink-900' : 'text-ink-700' }}"
                           :class="menu ? 'translate-y-0 opacity-100' : 'translate-y-full opacity-0'" style="transition-delay: {{ 60 + $i * 45 }}ms">
                            <span class="w-6 font-sans text-2xs font-semibold tabular-nums tracking-eyebrow text-camel-700">0{{ $i + 1 }}</span>
                            <span class="relative">{{ $label }}<span class="absolute -bottom-0.5 left-0 h-px bg-primary-500 transition-all duration-300 {{ $active ? 'w-full' : 'w-0 group-hover:w-full' }}"></span></span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
        <div class="container-page grid shrink-0 grid-cols-2 gap-3 border-t border-line py-6 text-sm">
            <a href="{{ $accountUrl }}" class="flex items-center gap-2 text-ink-800"><x-icon name="user" class="h-5 w-5" /> {{ $accountLabel }}</a>
            <a href="{{ route('tracking.index') }}" class="flex items-center gap-2 text-ink-800"><x-icon name="truck" class="h-5 w-5" /> Suivre ma commande</a>
            <p class="col-span-2 mt-2 text-xs text-ink-500">Paiement à la livraison · Livraison offerte dès {{ format_mad(config('shop.free_shipping_threshold')) }}</p>
        </div>
    </div>
</header>
