<x-account-layout title="Mon compte">
    <div class="relative overflow-hidden rounded-3xl bg-sand-100 p-6 sm:p-10">
        <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-sand-200/70" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-20 right-24 h-40 w-40 rounded-full bg-sage-200/60" aria-hidden="true"></div>
        <div class="relative">
            <p class="eyebrow">Bienvenue</p>
            <h1 class="display-title mt-3 text-4xl">{{ $user->name }}</h1>
            <p class="mt-2 text-ink-600">Retrouvez ici vos commandes et vos informations personnelles.</p>
            <dl class="mt-8 grid grid-cols-2 gap-3 sm:max-w-md">
                <div class="rounded-2xl bg-white/80 p-4 backdrop-blur"><dt class="text-xs text-ink-500">Commandes</dt><dd class="mt-1 font-display text-2xl font-medium text-ink-900">{{ $ordersCount }}</dd></div>
                <div class="rounded-2xl bg-white/80 p-4 backdrop-blur"><dt class="text-xs text-ink-500">Total dépensé</dt><dd class="mt-1 font-display text-2xl font-medium tabular-nums text-ink-900">{{ format_mad($totalSpent) }}</dd></div>
            </dl>
        </div>
    </div>

    <div class="mt-10 flex items-center justify-between">
        <h2 class="text-xl font-medium">Commandes récentes</h2>
        @if ($ordersCount > 0)<a href="{{ route('account.orders.index') }}" class="link text-sm">Tout voir</a>@endif
    </div>
    <div class="mt-5">
        @if ($recentOrders->isEmpty())
            <div class="flex flex-col items-center rounded-3xl bg-white px-6 py-14 text-center shadow-ring">
                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-cream-200 text-ink-500"><x-icon name="box" class="h-6 w-6" /></span>
                <p class="mt-4 text-ink-600">Vous n'avez pas encore passé de commande.</p>
                <x-button :href="route('shop.index')" variant="primary" class="mt-6">Découvrir la boutique</x-button>
            </div>
        @else
            @include('account.partials.orders-table', ['orders' => $recentOrders])
        @endif
    </div>
</x-account-layout>
