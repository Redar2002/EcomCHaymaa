<x-app-layout title="Commande confirmée">
    <div class="container-page max-w-3xl py-12">
        <div class="text-center">
            <span class="mx-auto flex h-20 w-20 animate-fade-up items-center justify-center rounded-full bg-emerald-100 text-emerald-600"><x-icon name="check-circle" class="h-10 w-10" /></span>
            <h1 class="mt-6 font-display text-3xl font-semibold sm:text-4xl">Merci pour votre commande !</h1>
            <p class="mt-3 text-sand-700">Votre commande <strong class="text-primary-600">{{ $order->number }}</strong> est bien enregistrée.</p>
            <p class="mt-1 text-sand-600">Nous vous appelons très vite au <strong>{{ \App\Support\Phone::format($order->phone) }}</strong> pour la confirmer.
                Un récapitulatif a été envoyé à <strong>{{ $order->email }}</strong>.</p>
        </div>

        <div class="mt-10 space-y-6">
            <div class="rounded-3xl bg-white p-6 shadow-soft">
                @include('partials.order-timeline')
            </div>
            @include('partials.order-summary')
        </div>

        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <x-button :href="$order->trackingUrl()" variant="secondary">Suivre ma commande</x-button>
            <x-button :href="route('shop.index')" variant="gradient">Continuer mes achats</x-button>
        </div>
    </div>
</x-app-layout>
