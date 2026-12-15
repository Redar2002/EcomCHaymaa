<x-guest-layout title="Mot de passe oublié">
    <h1 class="display-title text-4xl">Mot de passe oublié ?</h1>
    <p class="mt-2 text-ink-500">Indiquez votre e-mail, nous vous enverrons un lien pour choisir un nouveau mot de passe.</p>
    <x-auth-session-status class="mt-6" :status="session('status')" />
    <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-5">
        @csrf
        <x-input name="email" type="email" label="E-mail" required autofocus />
        <x-button size="lg" class="w-full">Envoyer le lien</x-button>
        <p class="text-center text-sm"><a href="{{ route('login') }}" class="link">Retour à la connexion</a></p>
    </form>
</x-guest-layout>
