<x-guest-layout title="Créer un compte">
    <h1 class="font-display text-3xl font-semibold">Créer mon compte</h1>
    <p class="mt-2 text-sand-600">Commandez plus vite et retrouvez l'historique de vos achats.</p>
    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
        @csrf
        <x-input name="name" label="Nom complet" required autofocus autocomplete="name" />
        <x-input name="email" type="email" label="E-mail" required autocomplete="username" />
        <x-input name="phone" type="tel" label="Téléphone (facultatif)" autocomplete="tel" placeholder="06 12 34 56 78" />
        <x-input name="password" type="password" label="Mot de passe" required autocomplete="new-password" hint="8 caractères minimum." />
        <x-input name="password_confirmation" type="password" label="Confirmez le mot de passe" required autocomplete="new-password" />
        <x-button size="lg" class="w-full">Créer mon compte</x-button>
        <p class="text-center text-sm text-sand-600">Déjà inscrit(e) ? <a href="{{ route('login') }}" class="link">Se connecter</a></p>
    </form>
</x-guest-layout>
