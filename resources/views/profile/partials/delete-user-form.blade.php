<section class="space-y-6">
    <header>
        <h2 class="text-lg font-semibold">Supprimer mon compte</h2>
        <p class="mt-1 text-sm text-sand-600">La suppression est définitive. Vos commandes passées restent conservées pour notre comptabilité, mais ne seront plus liées à votre compte.</p>
    </header>
    <x-button type="button" variant="danger" x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">Supprimer mon compte</x-button>
    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')
            <h2 class="text-lg font-semibold">Voulez-vous vraiment supprimer votre compte ?</h2>
            <p class="mt-1 text-sm text-sand-600">Saisissez votre mot de passe pour confirmer la suppression définitive de votre compte.</p>
            <x-input name="password" type="password" label="Mot de passe" bag="userDeletion" id="delete_password" class="mt-6" />
            <div class="mt-6 flex justify-end gap-3">
                <x-button type="button" variant="secondary" x-on:click="$dispatch('close')">Annuler</x-button>
                <x-button variant="danger">Supprimer définitivement</x-button>
            </div>
        </form>
    </x-modal>
</section>
