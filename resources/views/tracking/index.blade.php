<x-app-layout title="Suivre ma commande">
    <div class="container-page max-w-xl py-14 sm:py-20">
        <div class="text-center">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-sand-100 text-camel-700"><x-icon name="truck" class="h-7 w-7" /></span>
            <p class="eyebrow mt-6">Sans compte</p><h1 class="display-title mt-3 text-4xl">Suivre ma commande</h1>
            <p class="mx-auto mt-3 max-w-md text-ink-500">Saisissez votre numéro de commande et le téléphone utilisé lors de l'achat. Pas besoin de compte !</p>
        </div>
        <form method="POST" action="{{ route('tracking.lookup') }}" class="mt-10 space-y-5 rounded-3xl bg-white p-6 shadow-soft sm:p-8">
            @csrf
            <x-input name="number" icon="clipboard" label="Numéro de commande" placeholder="BZ-20260101-ABCDE" required autocomplete="off" class="uppercase" />
            <x-input name="phone" type="tel" icon="phone" label="Téléphone" placeholder="06 12 34 56 78" required autocomplete="tel" />
            <x-button class="w-full" size="lg" iconRight="arrow-right">Voir le suivi</x-button>
            <p class="text-center text-xs text-ink-500">Le lien de suivi figure aussi dans l'e-mail de confirmation.</p>
        </form>
    </div>
</x-app-layout>
