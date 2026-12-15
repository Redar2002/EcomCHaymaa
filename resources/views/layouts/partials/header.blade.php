@php
    use App\Enums\Segment;
    $navLink = 'relative py-2 text-[0.875rem] font-medium text-ink-800 transition hover:text-ink-900 after:absolute after:inset-x-0 after:-bottom-0.5 after:h-px after:origin-left after:scale-x-0 after:bg-ink-900 after:transition after:duration-300 hover:after:scale-x-100';
@endphp
{{-- Barre d'annonce --}}
<div class="bg-ink-900 text-cream">
    <div class="container-page flex h-9 items-center justify-center gap-6 text-[0.75rem] tracking-wide sm:justify-between">
        <p class="hidden items-center gap-2 text-cream/70 sm:flex"><x-icon name="cash" class="h-4 w-4" /> Paiement à la livraison partout au Maroc</p>
        <p class="text-center">Livraison offerte dès <span class="font-semibold text-sand-300">{{ format_mad(config('shop.free_shipping_threshold')) }}</span></p>
        <a href="{{ route('tracking.index') }}" class="hidden items-center gap-2 text-cream/70 transition hover:text-cream sm:flex"><x-icon name="truck" class="h-4 w-4" /> Suivre ma commande</a>
    </div>
</div>

<header x-data="{ menu: false, search: false, mega: false, scrolled: false }"
        x-init="scrolled = window.scrollY > 8" @scroll.window.passive="scrolled = window.scrollY > 8"
        @keydown.escape.window="search = false; mega = false; menu = false"
        :class="scrolled ? 'bg-cream/95 shadow-[0_1px_0_rgba(23,23,23,.06)] backdrop-blur-md' : 'bg-cream'"
        class="sticky top-0 z-50 transition-[background-color,box-shadow] duration-300">
    <div class="container-page grid h-16 grid-cols-[1fr_auto_1fr] items-center gap-4 lg:h-20">
        {{-- Gauche : menu mobile / navigation desktop --}}
        <div class="flex items-center">
            <button type="button" class="btn-icon -ml-2 lg:hidden" @click="menu = true" aria-label="Ouvrir le menu" :aria-expanded="menu">
                <x-icon name="menu" class="h-6 w-6" />
            </button>
            <nav class="hidden items-center gap-7 lg:flex" aria-label="Navigation principale">
                <div class="relative" @mouseenter="mega = true" @mouseleave="mega = false">
                    <button type="button" class="{{ $navLink }} inline-flex items-center gap-1" @click="mega = !mega" :aria-expanded="mega" aria-haspopup="true">
                        Collections <x-icon name="chevron-down" class="h-3.5 w-3.5 transition" ::class="mega && 'rotate-180'" />
                    </button>
                    {{-- Méga-menu --}}
                    <div x-show="mega" x-cloak x-transition:enter="transition ease-soft duration-200" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:leave="transition duration-150" x-transition:leave-end="opacity-0"
                         class="absolute -left-6 top-full z-50 pt-4">
                        <div class="grid w-[44rem] grid-cols-[1fr_1fr_14rem] gap-8 rounded-2xl bg-white p-8 shadow-lift ring-1 ring-ink-900/5">
                            <div>
                                <p class="eyebrow">Catégories</p>
                                <ul class="mt-4 space-y-2.5 text-sm">
                                    @foreach ($navCategories as $cat)
                                        <li><a href="{{ route('shop.index', ['categorie' => $cat->slug]) }}" class="link-quiet">{{ $cat->name }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div>
                                <p class="eyebrow">Pour qui ?</p>
                                <ul class="mt-4 space-y-2.5 text-sm">
                                    @foreach (Segment::cases() as $segment)
                                        <li><a href="{{ route('shop.index', ['segment' => $segment->value]) }}" class="link-quiet">{{ $segment->label() }}</a></li>
                                    @endforeach
                                    <li class="pt-2"><a href="{{ route('shop.index') }}" class="link">Toute la collection</a></li>
                                </ul>
                            </div>
                            <a href="{{ route('shop.index', ['promo' => 1]) }}" class="group relative flex flex-col justify-end overflow-hidden rounded-xl bg-sand-100 p-5">
                                <span class="absolute -right-10 -top-10 h-36 w-36 rounded-full bg-sand-300/50 transition duration-500 group-hover:scale-110"></span>
                                <span class="relative eyebrow">Offre douceur</span>
                                <span class="relative mt-2 font-display text-lg font-medium leading-snug text-ink-900">Les petits prix cocooning</span>
                                <span class="relative mt-3 inline-flex items-center gap-1 text-sm font-medium text-primary-700">Découvrir <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" /></span>
                            </a>
                        </div>
                    </div>
                </div>
                @foreach (Segment::cases() as $segment)
                    <a href="{{ route('shop.index', ['segment' => $segment->value]) }}" class="{{ $navLink }} {{ request('segment') === $segment->value ? 'after:scale-x-100' : '' }}">{{ $segment->label() }}</a>
                @endforeach
                <a href="{{ route('shop.index', ['promo' => 1]) }}" class="{{ $navLink }} !text-primary-700">Promotions</a>
            </nav>
        </div>

        {{-- Centre : logo --}}
        <a href="{{ route('home') }}" class="focus-ring rounded-md" aria-label="BZ Homewear — accueil"><x-logo /></a>

        {{-- Droite : actions --}}
        <div class="flex items-center justify-end gap-0.5 sm:gap-1">
            <button type="button" class="btn-icon" @click="search = !search; $nextTick(() => search && $refs.q.focus())" aria-label="Rechercher" :aria-expanded="search">
                <x-icon name="search" class="h-[1.375rem] w-[1.375rem]" />
            </button>
            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="btn-icon hidden sm:inline-flex" title="Mon compte" aria-label="Mon compte"><x-icon name="user" class="h-[1.375rem] w-[1.375rem]" /></a>
            @else
                <a href="{{ route('login') }}" class="btn-icon hidden sm:inline-flex" title="Se connecter" aria-label="Se connecter"><x-icon name="user" class="h-[1.375rem] w-[1.375rem]" /></a>
            @endauth
            <a href="{{ route('cart.index') }}" class="btn-icon relative -mr-2 sm:mr-0" aria-label="Panier ({{ $cartCount }} article{{ $cartCount > 1 ? 's' : '' }})">
                <x-icon name="bag" class="h-[1.375rem] w-[1.375rem]" />
                <span x-cloak x-show="$store.cart.count > 0" x-text="$store.cart.count"
                      class="absolute right-0.5 top-0.5 flex h-[1.125rem] min-w-[1.125rem] items-center justify-center rounded-full bg-primary-500 px-1 text-[0.625rem] font-semibold text-white ring-2 ring-cream">{{ $cartCount ?: '' }}</span>
            </a>
        </div>
    </div>

    {{-- Panneau de recherche --}}
    <div x-show="search" x-cloak x-transition:enter="transition ease-soft duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:leave="transition duration-150" x-transition:leave-end="opacity-0"
         class="absolute inset-x-0 top-full border-t border-ink-100 bg-cream shadow-soft" @click.outside="search = false">
        <form action="{{ route('shop.index') }}" method="GET" role="search" class="container-page flex items-center gap-3 py-5">
            <label for="header-search" class="sr-only">Rechercher un produit</label>
            <x-icon name="search" class="h-5 w-5 shrink-0 text-ink-400" />
            <input x-ref="q" id="header-search" name="q" type="search" value="{{ request('q') }}" placeholder="Pyjama satin, peignoir, chaussons…"
                   class="flex-1 border-0 bg-transparent px-0 font-display text-lg text-ink-900 placeholder:text-ink-400 focus:ring-0 sm:text-xl">
            <x-button size="sm">Rechercher</x-button>
        </form>
    </div>

    {{-- Menu mobile --}}
    <div x-show="menu" x-cloak class="fixed inset-0 z-[60] lg:hidden" role="dialog" aria-modal="true" aria-label="Menu">
        <div x-show="menu" x-transition.opacity class="absolute inset-0 bg-ink-900/40 backdrop-blur-[2px]" @click="menu = false"></div>
        <nav x-show="menu" x-transition:enter="transition ease-soft duration-300" x-transition:enter-start="-translate-x-full" x-transition:leave="transition ease-in duration-200" x-transition:leave-end="-translate-x-full"
             class="absolute inset-y-0 left-0 flex w-[22rem] max-w-[88%] flex-col overflow-y-auto bg-cream">
            <div class="flex h-16 items-center justify-between border-b border-ink-100 px-5">
                <x-logo />
                <button type="button" @click="menu = false" class="btn-icon -mr-2" aria-label="Fermer le menu"><x-icon name="x" class="h-6 w-6" /></button>
            </div>
            <div class="flex-1 px-5 py-6">
                <div class="grid grid-cols-3 gap-2">
                    @foreach (Segment::cases() as $segment)
                        <a href="{{ route('shop.index', ['segment' => $segment->value]) }}" class="rounded-xl bg-white px-3 py-3 text-center text-sm font-medium text-ink-900 shadow-soft">{{ $segment->label() }}</a>
                    @endforeach
                </div>
                <p class="eyebrow mt-8">Catégories</p>
                <ul class="mt-3 divide-y divide-ink-100">
                    @foreach ($navCategories as $cat)
                        <li><a href="{{ route('shop.index', ['categorie' => $cat->slug]) }}" class="flex items-center justify-between py-3.5 text-[0.9375rem] text-ink-800">{{ $cat->name }} <x-icon name="chevron-right" class="h-4 w-4 text-ink-400" /></a></li>
                    @endforeach
                </ul>
                <div class="mt-6 flex flex-col gap-2">
                    <x-button :href="route('shop.index')" class="w-full">Toute la collection</x-button>
                    <x-button :href="route('shop.index', ['promo' => 1])" variant="secondary" class="w-full">Promotions</x-button>
                </div>
            </div>
            <div class="space-y-1 border-t border-ink-100 bg-cream-200/60 px-5 py-5 text-sm">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="flex items-center gap-3 py-2 text-ink-800"><x-icon name="user" class="h-5 w-5" /> Mon compte</a>
                @else
                    <a href="{{ route('login') }}" class="flex items-center gap-3 py-2 text-ink-800"><x-icon name="user" class="h-5 w-5" /> Connexion / Inscription</a>
                @endauth
                <a href="{{ route('tracking.index') }}" class="flex items-center gap-3 py-2 text-ink-800"><x-icon name="truck" class="h-5 w-5" /> Suivre ma commande</a>
                <a href="{{ route('contact') }}" class="flex items-center gap-3 py-2 text-ink-800"><x-icon name="chat" class="h-5 w-5" /> Nous contacter</a>
            </div>
        </nav>
    </div>
</header>
