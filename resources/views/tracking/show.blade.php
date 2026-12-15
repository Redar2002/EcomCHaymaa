<x-app-layout :title="'Suivi '.$order->number">
    <div class="container-page max-w-3xl py-12">
        <div class="text-center">
            <p class="text-sm font-medium uppercase tracking-wider text-primary-600">Suivi de commande</p>
            <h1 class="mt-2 font-display text-3xl font-semibold">{{ $order->number }}</h1>
            <p class="mt-2 text-sand-600">Passée le {{ $order->created_at->translatedFormat('d F Y à H:i') }}</p>
            <x-badge :color="$order->status->color()" class="mt-3 px-3 py-1 text-sm">{{ $order->status->label() }}</x-badge>
        </div>
        <div class="mt-10 space-y-6">
            <div class="rounded-3xl bg-white p-6 shadow-soft">
                @include('partials.order-timeline')
            </div>
            @include('partials.order-summary')
        </div>
        <p class="mt-8 text-center text-sm text-sand-600">Une question ? <a href="{{ route('contact') }}" class="link">Contactez-nous</a> ou écrivez-nous sur WhatsApp ({{ config('shop.contact.whatsapp') }}).</p>
    </div>
</x-app-layout>
