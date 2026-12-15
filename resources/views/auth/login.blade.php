<x-guest-layout title="Connexion">
    <h1 class="font-display text-3xl font-semibold">Bon retour parmi nous</h1>
    <p class="mt-2 text-sand-600">Connectez-vous pour suivre vos commandes.</p>
    <x-auth-session-status class="mt-6" :status="session('status')" />
    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf
        <x-input name="email" type="email" label="E-mail" required autofocus autocomplete="username" />
        <x-input name="password" type="password" label="Mot de passe" required autocomplete="current-password" />
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-sand-700">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-sand-300 text-primary-500 focus:ring-primary-300">
                Se souvenir de moi
            </label>
            @if (Route::has('password.request'))
                <a class="link text-sm" href="{{ route('password.request') }}">Mot de passe oublié ?</a>
            @endif
        </div>
        <x-button size="lg" class="w-full">Se connecter</x-button>
        <p class="text-center text-sm text-sand-600">Pas encore de compte ? <a href="{{ route('register') }}" class="link">Créer un compte</a></p>
        <p class="text-center text-sm"><a href="{{ route('home') }}" class="text-sand-500 hover:text-primary-600">← Retour à la boutique</a></p>
    </form>
</x-guest-layout>
