<section>
    <header>
        <h2 class="text-lg font-semibold">Informations personnelles</h2>
        <p class="mt-1 text-sm text-sand-600">Ces informations pré-remplissent vos prochaines commandes.</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">@csrf</form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 max-w-xl space-y-5">
        @csrf
        @method('patch')
        <x-input name="name" label="Nom complet" :value="$user->name" required autocomplete="name" />
        <x-input name="email" type="email" label="E-mail" :value="$user->email" required autocomplete="username" />
        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <p class="text-sm text-sand-700">Votre adresse e-mail n'est pas vérifiée.
                <button form="send-verification" class="link">Renvoyer l'e-mail de vérification.</button>
            </p>
            @if (session('status') === 'verification-link-sent')
                <p class="text-sm font-medium text-emerald-700">Un nouveau lien de vérification vous a été envoyé.</p>
            @endif
        @endif
        <x-input name="phone" type="tel" label="Téléphone" :value="$user->phone" autocomplete="tel" placeholder="06 12 34 56 78" />
        <div class="flex items-center gap-4">
            <x-button>Enregistrer</x-button>
            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2500)" class="text-sm text-emerald-700">Enregistré.</p>
            @endif
        </div>
    </form>
</section>
