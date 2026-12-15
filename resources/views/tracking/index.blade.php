<x-app-layout title="Suivre ma commande">
    <div class="container-page max-w-xl py-12">
        <div class="text-center">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-primary-50 text-primary-500"><x-icon name="truck" class="h-8 w-8" /></span>
            <h1 class="mt-5 font-display text-3xl font-semibold">Suivre ma commande</h1>
            <p class="mt-2 text-sand-600">Saisissez votre numéro de commande et le téléphone utilisé lors de l'achat. Pas besoin de compte !</p>
        </div>
        <form method="POST" action="{{ route('tracking.lookup') }}" class="mt-8 space-y-5 rounded-3xl bg-white p-6 shadow-soft">
            @csrf
            <x-input name="number" label="Numéro de commande" placeholder="BZ-20260101-ABCDE" required autocomplete="off" class="uppercase" />
            <x-input name="phone" type="tel" label="Téléphone" placeholder="06 12 34 56 78" required autocomplete="tel" />
            <x-button class="w-full" size="lg">Voir le suivi</x-button>
            <p class="text-center text-xs text-sand-600">Le lien de suivi figure aussi dans l'e-mail de confirmation.</p>
        </form>
    </div>
</x-app-layout>
