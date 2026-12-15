<x-account-layout :title="'Commande '.$order->number" :breadcrumbs="['Mes commandes' => route('account.orders.index'), $order->number => null]">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="eyebrow">Commande</p>
            <h1 class="display-title mt-2 text-4xl">{{ $order->number }}</h1>
            <p class="mt-2 text-ink-500">Passée le {{ $order->created_at->translatedFormat('d F Y à H:i') }}</p>
        </div>
        <x-badge :color="$order->status->color()" dot>{{ $order->status->label() }}</x-badge>
    </div>
    <div class="mt-8 space-y-6">
        <div class="rounded-3xl bg-white p-6 shadow-soft sm:p-8">@include('partials.order-timeline')</div>
        @include('partials.order-summary')
    </div>
</x-account-layout>
