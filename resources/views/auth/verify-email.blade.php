<x-guest-layout title="Vérification de l'e-mail">
    <h1 class="font-display text-3xl font-semibold">Vérifiez votre e-mail</h1>
    <p class="mt-2 text-sand-600">Merci pour votre inscription ! Cliquez sur le lien que nous venons de vous envoyer pour vérifier votre adresse. Rien reçu ? Nous pouvons vous en renvoyer un.</p>
    @if (session('status') == 'verification-link-sent')
        <x-alert type="success" class="mt-6">Un nouveau lien de vérification a été envoyé.</x-alert>
    @endif
    <div class="mt-8 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-button>Renvoyer l'e-mail</x-button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="text-sm text-sand-600 underline hover:text-primary-600">Se déconnecter</button>
        </form>
    </div>
</x-guest-layout>
