<x-app-layout :title="'Suivi '.$order->number">
    <div class="container-page max-w-3xl py-14 sm:py-16">
        <div class="text-center">
            <p class="eyebrow">Suivi de commande</p>
            <h1 class="display-title mt-3 text-4xl">{{ $order->number }}</h1>
            <p class="mt-2 text-ink-500">Passée le {{ $order->created_at->translatedFormat('d F Y à H:i') }}</p>
            <x-badge :color="$order->status->color()" class="mt-4" dot>{{ $order->status->label() }}</x-badge>
        </div>
        <div class="mt-10 space-y-6">
            <div class="rounded-3xl bg-white p-6 shadow-soft sm:p-8">
                @include('partials.order-timeline')
            </div>
            @include('partials.order-summary')
        </div>
        <p class="mt-8 text-center text-sm text-ink-500">Une question ? <a href="{{ route('contact') }}" class="link">Contactez-nous</a> ou écrivez-nous sur WhatsApp ({{ config('shop.contact.whatsapp') }}).</p>
    </div>
</x-app-layout>
