@php use App\Support\Phone; @endphp
<x-admin-layout :title="'Commande '.$order->number">
    <x-admin.page-header :title="$order->number" :subtitle="'Passée le '.$order->created_at->translatedFormat('d F Y à H:i')">
        <x-slot:actions>
            <x-badge :color="$order->status->color()" class="px-3 py-1 text-sm">{{ $order->status->label() }}</x-badge>
            <x-button :href="route('admin.orders.index')" variant="secondary">Retour</x-button>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <x-admin.card title="Suivi">@include('partials.order-timeline')</x-admin.card>

            <x-admin.card title="Articles" :padding="false">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-sand-100 text-xs uppercase tracking-wider text-sand-600">
                            <tr><th class="px-6 py-3">Produit</th><th class="px-6 py-3">Taille</th><th class="px-6 py-3">Prix unitaire</th><th class="px-6 py-3">Qté</th><th class="px-6 py-3 text-right">Total</th></tr>
                        </thead>
                        <tbody class="divide-y divide-sand-200">
                            @foreach ($order->items as $item)
                                <tr>
                                    <td class="px-6 py-3">
                                        <div class="flex items-center gap-3">
                                            @if ($item->product?->imageUrl())<img src="{{ $item->product->imageUrl() }}" alt="" class="h-12 w-10 rounded-lg object-cover">@endif
                                            @if ($item->product)
                                                <a href="{{ route('admin.products.edit', $item->product) }}" class="font-medium hover:text-primary-600">{{ $item->product_name }}</a>
                                            @else
                                                <span class="font-medium">{{ $item->product_name }}</span> <x-badge>supprimé</x-badge>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-3">{{ $item->size }}</td>
                                    <td class="px-6 py-3">{{ format_mad($item->unit_price) }}</td>
                                    <td class="px-6 py-3">{{ $item->quantity }}</td>
                                    <td class="px-6 py-3 text-right font-medium">{{ format_mad($item->line_total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <dl class="space-y-2 border-t border-sand-200 px-6 py-4 text-sm">
                    <div class="flex justify-between"><dt class="text-sand-600">Sous-total</dt><dd>{{ format_mad($order->subtotal) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-sand-600">Livraison</dt><dd>{{ (float) $order->shipping_fee > 0 ? format_mad($order->shipping_fee) : 'Offerte' }}</dd></div>
                    <div class="flex justify-between text-base font-semibold"><dt>Total</dt><dd class="text-primary-600">{{ format_mad($order->total) }}</dd></div>
                </dl>
            </x-admin.card>
        </div>

        <div class="space-y-6">
            <x-admin.card title="Changer le statut">
                @if ($order->status->isFinal())
                    <p class="text-sm text-sand-600">Cette commande est {{ mb_strtolower($order->status->label()) }} : son statut ne peut plus évoluer.</p>
                @else
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="space-y-4">
                        @csrf @method('PATCH')
                        <x-select name="status" label="Nouveau statut" :options="collect($order->status->allowedTransitions())->mapWithKeys(fn ($s) => [$s->value => $s->label()])" required />
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="notify_customer" value="1" checked class="rounded border-sand-300 text-primary-500 focus:ring-primary-300">
                            Prévenir le client par e-mail
                        </label>
                        <p class="text-xs text-sand-500">L'annulation réintègre automatiquement les articles dans le stock.</p>
                        <x-button class="w-full">Mettre à jour</x-button>
                    </form>
                @endif
            </x-admin.card>

            <x-admin.card title="Client">
                <dl class="space-y-3 text-sm">
                    <div><dt class="text-sand-500">Nom</dt><dd class="font-medium">{{ $order->customer_name }} @if ($order->user)<x-badge color="blue">Compte client</x-badge>@endif</dd></div>
                    <div><dt class="text-sand-500">Téléphone</dt><dd class="flex flex-wrap items-center gap-2 font-medium">
                        <a href="tel:{{ Phone::toInternational($order->phone) }}" class="hover:text-primary-600">{{ Phone::format($order->phone) }}</a>
                        @if ($wa = Phone::toInternational($order->phone))
                            <a href="https://wa.me/{{ ltrim($wa, '+') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-xs text-emerald-700 hover:bg-emerald-100"><x-icon name="whatsapp" class="h-3.5 w-3.5" /> WhatsApp</a>
                        @endif
                    </dd></div>
                    <div><dt class="text-sand-500">E-mail</dt><dd class="font-medium"><a href="mailto:{{ $order->email }}" class="hover:text-primary-600">{{ $order->email }}</a></dd></div>
                    <div><dt class="text-sand-500">Adresse</dt><dd class="font-medium">{{ $order->address }}<br>{{ $order->city }}</dd></div>
                    @if ($order->notes)<div><dt class="text-sand-500">Note</dt><dd class="rounded-2xl bg-sand-100 p-3">{{ $order->notes }}</dd></div>@endif
                    <div><dt class="text-sand-500">Paiement</dt><dd class="font-medium">{{ $order->payment_method->label() }} <x-badge :color="$order->payment_status->color()">{{ $order->payment_status->label() }}</x-badge></dd></div>
                </dl>
            </x-admin.card>

            <x-admin.card title="E-mail de confirmation">
                @if ($order->confirmation_sent_at)
                    <p class="text-sm text-emerald-700">Envoyé le {{ $order->confirmation_sent_at->format('d/m/Y à H:i') }}.</p>
                @else
                    <p class="text-sm text-amber-700">Pas encore envoyé ({{ $order->confirmation_attempts }} tentative(s)). Relance automatique toutes les 15 minutes.</p>
                    @if ($order->confirmation_error)<p class="mt-2 break-words rounded-2xl bg-red-50 p-3 text-xs text-red-700">{{ $order->confirmation_error }}</p>@endif
                @endif
                <form method="POST" action="{{ route('admin.orders.resend', $order) }}" class="mt-4">
                    @csrf
                    <x-button variant="secondary" size="sm" icon="refresh">Renvoyer la confirmation</x-button>
                </form>
            </x-admin.card>
        </div>
    </div>
</x-admin-layout>
