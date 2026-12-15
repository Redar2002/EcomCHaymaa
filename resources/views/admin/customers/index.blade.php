<x-admin-layout title="Clients">
    <x-admin.page-header title="Clients" :subtitle="$customers->total().' client(s) inscrit(s)'" />
    <form method="GET" class="mb-6 flex gap-2 rounded-2xl bg-white p-4 shadow-ring">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Nom, e-mail, téléphone…" class="form-control" aria-label="Rechercher un client">
        <x-button variant="soft" icon="search">Rechercher</x-button>
    </form>
    <div class="overflow-hidden rounded-2xl bg-white shadow-ring">
        <div class="overflow-x-auto">
            <table class="table-base">
                <thead>
                    <tr><th>Client</th><th>Téléphone</th><th>Inscrit le</th><th>Commandes</th><th class="text-right">Total dépensé</th></tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                        <tr>
                            <td><p class="font-medium">{{ $customer->name }}</p><a href="mailto:{{ $customer->email }}" class="text-xs text-ink-500 hover:text-primary-700">{{ $customer->email }}</a></td>
                            <td>{{ $customer->phone ? \App\Support\Phone::format($customer->phone) : '—' }}</td>
                            <td class="text-ink-500">{{ $customer->created_at->format('d/m/Y') }}</td>
                            <td>
                                @if ($customer->orders_count)
                                    <a href="{{ route('admin.orders.index', ['q' => $customer->email]) }}" class="link">{{ $customer->orders_count }}</a>
                                @else
                                    0
                                @endif
                            </td>
                            <td class="text-right font-medium">{{ format_mad($customer->total_spent ?? 0) }}</td>
                        </tr>
                    @empty
                        <x-admin.empty>Aucun client.</x-admin.empty>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">{{ $customers->links() }}</div>
</x-admin-layout>
