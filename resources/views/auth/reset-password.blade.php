<x-guest-layout title="Nouveau mot de passe">
    <h1 class="font-display text-3xl font-semibold">Nouveau mot de passe</h1>
    <form method="POST" action="{{ route('password.store') }}" class="mt-8 space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-input name="email" type="email" label="E-mail" :value="$request->email" required autofocus autocomplete="username" />
        <x-input name="password" type="password" label="Nouveau mot de passe" required autocomplete="new-password" />
        <x-input name="password_confirmation" type="password" label="Confirmation" required autocomplete="new-password" />
        <x-button size="lg" class="w-full">Réinitialiser le mot de passe</x-button>
    </form>
</x-guest-layout>
