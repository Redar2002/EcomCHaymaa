<x-admin-layout :title="$message->subject">
    <x-admin.page-header :title="$message->subject" :subtitle="'Reçu le '.$message->created_at->translatedFormat('d F Y à H:i')">
        <x-slot:actions><x-button :href="route('admin.messages.index')" variant="secondary">Retour</x-button></x-slot:actions>
    </x-admin.page-header>
    <div class="grid gap-6 xl:grid-cols-3">
        <x-admin.card title="Message" class="xl:col-span-2">
            <div class="whitespace-pre-line leading-relaxed text-sand-800">{{ $message->message }}</div>
        </x-admin.card>
        <div class="space-y-6">
            <x-admin.card title="Expéditeur">
                <dl class="space-y-3 text-sm">
                    <div><dt class="text-sand-500">Nom</dt><dd class="font-medium">{{ $message->name }}</dd></div>
                    <div><dt class="text-sand-500">E-mail</dt><dd class="font-medium">{{ $message->email }}</dd></div>
                    @if ($message->phone)<div><dt class="text-sand-500">Téléphone</dt><dd class="font-medium">{{ \App\Support\Phone::format($message->phone) }}</dd></div>@endif
                </dl>
                <div class="mt-5 flex flex-col gap-2">
                    <x-button :href="'mailto:'.$message->email.'?subject='.rawurlencode('Re: '.$message->subject)" icon="mail">Répondre par e-mail</x-button>
                    @if ($wa = $message->whatsappUrl())
                        <x-button :href="$wa.'?text='.rawurlencode('Bonjour '.$message->name.', merci pour votre message à BZ Homewear. ')" variant="secondary" target="_blank" rel="noopener" class="!text-emerald-700">
                            <x-icon name="whatsapp" class="h-4 w-4" /> Répondre sur WhatsApp
                        </x-button>
                    @endif
                </div>
            </x-admin.card>
            <x-confirm-delete :action="route('admin.messages.destroy', $message)" label="Supprimer le message" message="Ce message sera définitivement supprimé." />
        </div>
    </div>
</x-admin-layout>
