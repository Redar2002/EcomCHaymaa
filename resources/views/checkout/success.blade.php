<x-app-layout title="Commande confirmée">
    <div class="container-page max-w-3xl pb-16 pt-8 sm:pt-10">
        <div class="flex justify-center">@include('partials.checkout-steps', ['current' => 3])</div>

        <div class="mt-10 text-center">
            <span class="mx-auto flex h-20 w-20 animate-fade-up items-center justify-center rounded-full bg-sage-100 text-sage-700 ring-8 ring-sage-50"><x-icon name="check" class="h-9 w-9" /></span>
            <p class="eyebrow mt-8">Commande enregistrée</p>
            <h1 class="display-title mt-3">Merci pour votre commande !</h1>
            <p class="mt-4 text-ink-700">Votre commande <strong class="font-semibold text-ink-900">{{ $order->number }}</strong> est bien enregistrée.</p>
            <p class="mx-auto mt-1 max-w-xl text-ink-500">Nous vous appelons très vite au <strong class="font-medium text-ink-800">{{ \App\Support\Phone::format($order->phone) }}</strong> pour la confirmer.
                Un récapitulatif a été envoyé à <strong class="font-medium text-ink-800">{{ $order->email }}</strong>.</p>
        </div>

        <div class="mt-12 space-y-6">
            <div class="rounded-3xl bg-white p-6 shadow-soft sm:p-8">
                @include('partials.order-timeline')
            </div>
            @include('partials.order-summary')
        </div>

        <div class="mt-10 flex flex-col justify-center gap-3 sm:flex-row">
            <x-button :href="$order->trackingUrl()" variant="outline" icon="truck">Suivre ma commande</x-button>
            <x-button :href="route('shop.index')" variant="primary" iconRight="arrow-right">Continuer mes achats</x-button>
        </div>
    </div>
</x-app-layout>
