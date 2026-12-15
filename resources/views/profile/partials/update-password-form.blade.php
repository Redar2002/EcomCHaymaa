<section>
    <header>
        <h2 class="text-lg font-semibold">Mot de passe</h2>
        <p class="mt-1 text-sm text-sand-600">Utilisez un mot de passe long et unique pour sécuriser votre compte.</p>
    </header>
    <form method="post" action="{{ route('password.update') }}" class="mt-6 max-w-xl space-y-5">
        @csrf
        @method('put')
        <x-input name="current_password" type="password" label="Mot de passe actuel" autocomplete="current-password" bag="updatePassword" id="update_password_current_password" />
        <x-input name="password" type="password" label="Nouveau mot de passe" autocomplete="new-password" bag="updatePassword" id="update_password_password" />
        <x-input name="password_confirmation" type="password" label="Confirmation" autocomplete="new-password" bag="updatePassword" id="update_password_password_confirmation" />
        <div class="flex items-center gap-4">
            <x-button>Mettre à jour</x-button>
            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2500)" class="text-sm text-emerald-700">Mot de passe modifié.</p>
            @endif
        </div>
    </form>
</section>
