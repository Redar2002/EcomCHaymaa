<x-guest-layout title="Connexion">
    <h1 class="display-title text-4xl">Bon retour parmi nous</h1>
    <p class="mt-2 text-ink-500">Connectez-vous pour suivre vos commandes.</p>
    <x-auth-session-status class="mt-6" :status="session('status')" />
    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf
        <x-input name="email" type="email" label="E-mail" icon="mail" required autofocus autocomplete="username" />
        <x-input name="password" type="password" label="Mot de passe" icon="lock" required autocomplete="current-password" />
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-ink-700">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-ink-200 text-primary-500 focus:ring-primary-200">
                Se souvenir de moi
            </label>
            @if (Route::has('password.request'))
                <a class="link text-sm" href="{{ route('password.request') }}">Mot de passe oublié ?</a>
            @endif
        </div>
        <x-button size="lg" class="w-full">Se connecter</x-button>
        <p class="text-center text-sm text-ink-500">Pas encore de compte ? <a href="{{ route('register') }}" class="link">Créer un compte</a></p>
        <p class="text-center text-sm"><a href="{{ route('home') }}" class="link-quiet">← Retour à la boutique</a></p>
    </form>
</x-guest-layout>
