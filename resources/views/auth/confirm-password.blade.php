<x-guest-layout title="Confirmation">
    <h1 class="display-title text-4xl">Zone sécurisée</h1>
    <p class="mt-2 text-ink-500">Merci de confirmer votre mot de passe pour continuer.</p>
    <form method="POST" action="{{ route('password.confirm') }}" class="mt-8 space-y-5">
        @csrf
        <x-input name="password" type="password" label="Mot de passe" required autocomplete="current-password" />
        <x-button size="lg" class="w-full">Confirmer</x-button>
    </form>
</x-guest-layout>
