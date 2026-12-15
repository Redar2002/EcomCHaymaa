<x-admin-layout title="Commandes">
    <x-admin.page-header title="Commandes" :subtitle="$orders->total().' commande(s)'" />

    <div class="mb-4 flex flex-wrap gap-2">
        <a href="{{ route('admin.orders.index', request()->except(['statut', 'page'])) }}" class="chip {{ ! request('statut') ? 'chip-active' : '' }}">Toutes <span class="text-sand-500">{{ $counts->sum() }}</span></a>
        @foreach ($statuses as $status)
            <a href="{{ route('admin.orders.index', array_merge(request()->except('page'), ['statut' => $status->value])) }}" class="chip {{ request('statut') === $status->value ? 'chip-active' : '' }}">
                {{ $status->label() }} <span class="text-sand-500">{{ $counts[$status->value] ?? 0 }}</span>
            </a>
        @endforeach
    </div>

    <form method="GET" class="mb-6 grid gap-3 rounded-3xl bg-white p-4 shadow-soft sm:grid-cols-2 lg:grid-cols-5">
        @if (request('statut'))<input type="hidden" name="statut" value="{{ request('statut') }}">@endif
        <input type="search" name="q" value="{{ request('q') }}" placeholder="N°, client, téléphone, e-mail…" class="form-control lg:col-span-2" aria-label="Rechercher">
        <div><label class="sr-only" for="du">Du</label><input id="du" type="date" name="du" value="{{ request('du') }}" class="form-control" title="Du"></div>
        <div><label class="sr-only" for="au">Au</label><input id="au" type="date" name="au" value="{{ request('au') }}" class="form-control" title="Au"></div>
        <div class="flex gap-2">
            <x-button variant="soft" class="flex-1" icon="filter">Filtrer</x-button>
            @if (request()->hasAny(['q', 'du', 'au', 'statut']))
                <x-button :href="route('admin.orders.index')" variant="ghost">Effacer</x-button>
            @endif
        </div>
    </form>

    <div class="overflow-hidden rounded-3xl bg-white shadow-soft">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-sand-100 text-xs uppercase tracking-wider text-sand-600">
                    <tr><th class="px-5 py-3">Commande</th><th class="px-5 py-3">Client</th><th class="px-5 py-3">Articles</th><th class="px-5 py-3">Statut</th><th class="px-5 py-3">E-mail</th><th class="px-5 py-3 text-right">Total</th></tr>
                </thead>
                <tbody class="divide-y divide-sand-200">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-sand-50">
                            <td class="px-5 py-3">
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-primary-600 hover:underline">{{ $order->number }}</a>
                                <p class="text-xs text-sand-500">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                            </td>
                            <td class="px-5 py-3">{{ $order->customer_name }}<p class="text-xs text-sand-500">{{ \App\Support\Phone::format($order->phone) }} · {{ $order->city }}</p></td>
                            <td class="px-5 py-3">{{ (int) $order->items_quantity }}</td>
                            <td class="px-5 py-3"><x-badge :color="$order->status->color()">{{ $order->status->label() }}</x-badge></td>
                            <td class="px-5 py-3">
                                @if ($order->confirmation_sent_at)
                                    <x-badge color="green">Envoyé</x-badge>
                                @else
                                    <x-badge color="amber" title="{{ $order->confirmation_error }}">En attente</x-badge>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right font-medium">{{ format_mad($order->total) }}</td>
                        </tr>
                    @empty
                        <x-admin.empty>Aucune commande ne correspond.</x-admin.empty>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
</x-admin-layout>
