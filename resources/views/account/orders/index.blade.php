<x-account-layout title="Mes commandes" :breadcrumbs="['Mes commandes' => null]">
    <h1 class="font-display text-3xl font-semibold">Mes commandes</h1>
    <div class="mt-6">
        @if ($orders->isEmpty())
            <div class="card px-6 py-12 text-center">
                <p class="text-sand-600">Aucune commande pour le moment.</p>
                <x-button :href="route('shop.index')" variant="gradient" class="mt-4">Commencer mon shopping</x-button>
            </div>
        @else
            @include('account.partials.orders-table')
            <div class="mt-6">{{ $orders->links() }}</div>
        @endif
    </div>
</x-account-layout>
