<x-admin-layout title="Clients">
    <x-admin.page-header title="Clients" :subtitle="$customers->total().' client(s) inscrit(s)'" />
    <form method="GET" class="mb-6 flex gap-2 rounded-3xl bg-white p-4 shadow-soft">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Nom, e-mail, téléphone…" class="form-control" aria-label="Rechercher un client">
        <x-button variant="soft" icon="search">Rechercher</x-button>
    </form>
    <div class="overflow-hidden rounded-3xl bg-white shadow-soft">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-sand-100 text-xs uppercase tracking-wider text-sand-600">
                    <tr><th class="px-5 py-3">Client</th><th class="px-5 py-3">Téléphone</th><th class="px-5 py-3">Inscrit le</th><th class="px-5 py-3">Commandes</th><th class="px-5 py-3 text-right">Total dépensé</th></tr>
                </thead>
                <tbody class="divide-y divide-sand-200">
                    @forelse ($customers as $customer)
                        <tr class="hover:bg-sand-50">
                            <td class="px-5 py-3"><p class="font-medium">{{ $customer->name }}</p><a href="mailto:{{ $customer->email }}" class="text-xs text-sand-500 hover:text-primary-600">{{ $customer->email }}</a></td>
                            <td class="px-5 py-3">{{ $customer->phone ? \App\Support\Phone::format($customer->phone) : '—' }}</td>
                            <td class="px-5 py-3 text-sand-600">{{ $customer->created_at->format('d/m/Y') }}</td>
                            <td class="px-5 py-3">
                                @if ($customer->orders_count)
                                    <a href="{{ route('admin.orders.index', ['q' => $customer->email]) }}" class="link">{{ $customer->orders_count }}</a>
                                @else
                                    0
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right font-medium">{{ format_mad($customer->total_spent ?? 0) }}</td>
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
