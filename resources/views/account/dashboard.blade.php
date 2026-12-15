<x-account-layout title="Mon compte">
    <div class="rounded-4xl bg-brand-gradient p-6 text-white shadow-soft sm:p-8">
        <p class="text-white/80">Bienvenue,</p>
        <h1 class="font-display text-3xl font-semibold text-white">{{ $user->name }}</h1>
        <div class="mt-6 grid grid-cols-2 gap-4 sm:max-w-md">
            <div class="rounded-2xl bg-white/15 p-4"><p class="text-sm text-white/80">Commandes</p><p class="text-2xl font-bold">{{ $ordersCount }}</p></div>
            <div class="rounded-2xl bg-white/15 p-4"><p class="text-sm text-white/80">Total dépensé</p><p class="text-2xl font-bold">{{ format_mad($totalSpent) }}</p></div>
        </div>
    </div>

    <div class="mt-8 flex items-center justify-between">
        <h2 class="text-xl font-semibold">Commandes récentes</h2>
        @if ($ordersCount > 0)<a href="{{ route('account.orders.index') }}" class="link text-sm">Tout voir</a>@endif
    </div>
    <div class="mt-4">
        @if ($recentOrders->isEmpty())
            <div class="card px-6 py-12 text-center">
                <p class="text-sand-600">Vous n'avez pas encore passé de commande.</p>
                <x-button :href="route('shop.index')" variant="gradient" class="mt-4">Découvrir la boutique</x-button>
            </div>
        @else
            @include('account.partials.orders-table', ['orders' => $recentOrders])
        @endif
    </div>
</x-account-layout>
