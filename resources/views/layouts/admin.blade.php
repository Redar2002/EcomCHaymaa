<!DOCTYPE html>
<html lang="fr">
<head>
    @include('layouts.partials.head', ['title' => ($title ? $title.' · ' : '').'Administration'])
    <meta name="robots" content="noindex, nofollow">
</head>
<body class="font-sans" x-data="{ sidebar: false }">
    <div class="flex min-h-screen">
        <div x-show="sidebar" x-cloak class="fixed inset-0 z-30 bg-sand-900/50 lg:hidden" @click="sidebar = false"></div>
        <aside :class="sidebar ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-sand-900 p-4 transition-transform lg:static lg:translate-x-0">
            <a href="{{ route('admin.dashboard') }}" class="mb-8 px-2 pt-2"><x-logo light /></a>
            <nav class="flex-1 space-y-1" aria-label="Administration">
                <x-admin.nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" icon="chart">Tableau de bord</x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')" icon="clipboard">Commandes</x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.products.index')" :active="request()->routeIs('admin.products.*')" icon="tag">Produits</x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')" icon="box">Catégories</x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.customers.index')" :active="request()->routeIs('admin.customers.*')" icon="users">Clients</x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.messages.index')" :active="request()->routeIs('admin.messages.*')" icon="mail" :count="$unreadMessages">Messages</x-admin.nav-link>
            </nav>
            <div class="space-y-1 border-t border-white/10 pt-4">
                <x-admin.nav-link :href="route('home')" icon="external">Voir la boutique</x-admin.nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="flex w-full items-center gap-3 rounded-2xl px-4 py-2.5 text-sm font-medium text-sand-300 hover:bg-white/10 hover:text-white"><x-icon name="logout" class="h-5 w-5" /> Déconnexion</button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-20 flex h-16 items-center gap-4 border-b border-sand-200 bg-sand-50/90 px-4 backdrop-blur sm:px-8">
                <button type="button" class="-ml-2 rounded-full p-2 lg:hidden" @click="sidebar = true" aria-label="Menu"><x-icon name="menu" class="h-6 w-6" /></button>
                <p class="text-sm text-sand-600">Administration</p>
                <div class="ml-auto flex items-center gap-3 text-sm">
                    <span class="hidden text-sand-700 sm:inline">{{ auth()->user()->name }}</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-gradient font-semibold text-white">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                </div>
            </header>
            <main class="flex-1 px-4 py-8 sm:px-8">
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
