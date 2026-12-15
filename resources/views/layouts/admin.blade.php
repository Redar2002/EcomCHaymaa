<!DOCTYPE html>
<html lang="fr">
<head>
    @include('layouts.partials.head', ['title' => ($title ? $title.' · ' : '').'Administration'])
    <meta name="robots" content="noindex, nofollow">
</head>
<body class="bg-cream-100 font-sans" x-data="{ sidebar: false }" @keydown.escape.window="sidebar = false">
    <a href="#admin-main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-white focus:px-4 focus:py-2 focus:shadow-lift">Aller au contenu</a>
    <div class="flex min-h-screen">
        <div x-show="sidebar" x-cloak x-transition.opacity class="fixed inset-0 z-30 bg-ink-900/50 lg:hidden" @click="sidebar = false"></div>
        <div class="lg:w-64 lg:shrink-0 lg:bg-ink-900">
        <aside :class="sidebar ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-ink-900 px-4 pb-4 pt-6 transition-transform duration-300 ease-soft lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">
            <div class="flex items-center justify-between px-2">
                <a href="{{ route('admin.dashboard') }}"><x-logo light /></a>
                <button type="button" class="rounded-full p-2 text-ink-300 hover:text-white lg:hidden" @click="sidebar = false" aria-label="Fermer le menu"><x-icon name="x" class="h-5 w-5" /></button>
            </div>
            <p class="mt-10 px-3.5 text-2xs font-semibold uppercase tracking-eyebrow text-ink-500">Gestion</p>
            <nav class="mt-3 flex-1 space-y-0.5 overflow-y-auto" aria-label="Administration">
                <x-admin.nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" icon="chart">Tableau de bord</x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')" icon="clipboard">Commandes</x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.products.index')" :active="request()->routeIs('admin.products.*')" icon="tag">Produits</x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')" icon="box">Catégories</x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.customers.index')" :active="request()->routeIs('admin.customers.*')" icon="users">Clients</x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.messages.index')" :active="request()->routeIs('admin.messages.*')" icon="mail" :count="$unreadMessages">Messages</x-admin.nav-link>
            </nav>
            <div class="space-y-0.5 border-t border-white/10 pt-4">
                <x-admin.nav-link :href="route('home')" icon="external">Voir la boutique</x-admin.nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="flex w-full items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium text-ink-300 transition hover:bg-white/5 hover:text-white"><x-icon name="logout" class="h-[1.125rem] w-[1.125rem] text-ink-400" /> Déconnexion</button>
                </form>
            </div>
        </aside>
        </div>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-20 flex h-16 items-center gap-4 border-b border-ink-100 bg-cream-100/85 px-4 backdrop-blur-md sm:px-8">
                <button type="button" class="-ml-2 rounded-full p-2 text-ink-700 lg:hidden" @click="sidebar = true" aria-label="Ouvrir le menu"><x-icon name="menu" class="h-6 w-6" /></button>
                <p class="flex items-center gap-2 text-sm text-ink-500"><span class="hidden sm:inline">BZ Homewear</span><span class="hidden text-ink-300 sm:inline">/</span><span class="font-medium text-ink-800">{{ $title ?? 'Administration' }}</span></p>
                <div class="ml-auto flex items-center gap-3 text-sm">
                    <a href="{{ route('home') }}" class="btn btn-sm btn-ghost hidden sm:inline-flex" target="_blank" rel="noopener"><x-icon name="external" class="h-4 w-4" /> Boutique</a>
                    <span class="hidden text-ink-700 md:inline">{{ auth()->user()->name }}</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-sand-200 font-display font-medium text-camel-700">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                </div>
            </header>
            <main id="admin-main" class="flex-1 px-4 py-8 sm:px-8 sm:py-10">
                <div class="mx-auto max-w-7xl">
                    @if (session()->hasAny(['success', 'error', 'warning', 'info']))
                        <div class="mb-6"><x-flash /></div>
                    @endif
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
    <x-toasts />
</body>
</html>
