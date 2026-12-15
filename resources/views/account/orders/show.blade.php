<x-account-layout :title="'Commande '.$order->number" :breadcrumbs="['Mes commandes' => route('account.orders.index'), $order->number => null]">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="font-display text-3xl font-semibold">{{ $order->number }}</h1>
            <p class="text-sand-600">Passée le {{ $order->created_at->translatedFormat('d F Y à H:i') }}</p>
        </div>
        <x-badge :color="$order->status->color()" class="px-3 py-1 text-sm">{{ $order->status->label() }}</x-badge>
    </div>
    <div class="mt-6 space-y-6">
        <div class="rounded-3xl bg-white p-6 shadow-soft">@include('partials.order-timeline')</div>
        @include('partials.order-summary')
    </div>
</x-account-layout>
