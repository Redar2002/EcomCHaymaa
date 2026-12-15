<x-account-layout title="Mes commandes" :breadcrumbs="['Mes commandes' => null]">
    <h1 class="display-title text-4xl">Mes commandes</h1>
    <div class="mt-8">
        @if ($orders->isEmpty())
            <div class="flex flex-col items-center rounded-3xl bg-white px-6 py-14 text-center shadow-ring">
                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-cream-200 text-ink-500"><x-icon name="box" class="h-6 w-6" /></span>
                <p class="mt-4 text-ink-600">Aucune commande pour le moment.</p>
                <x-button :href="route('shop.index')" variant="primary" class="mt-6">Commencer mon shopping</x-button>
            </div>
        @else
            @include('account.partials.orders-table')
            <div class="mt-8">{{ $orders->links() }}</div>
        @endif
    </div>
</x-account-layout>
