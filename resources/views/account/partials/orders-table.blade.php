<div class="overflow-hidden rounded-3xl bg-white shadow-soft">
    <table class="w-full text-left text-sm">
        <thead class="bg-sand-100 text-xs uppercase tracking-wider text-sand-600">
            <tr>
                <th class="px-5 py-3">Commande</th>
                <th class="hidden px-5 py-3 sm:table-cell">Date</th>
                <th class="px-5 py-3">Statut</th>
                <th class="px-5 py-3 text-right">Total</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-sand-200">
            @foreach ($orders as $order)
                <tr class="hover:bg-sand-50">
                    <td class="px-5 py-4"><a href="{{ route('account.orders.show', $order) }}" class="font-semibold text-primary-600 hover:underline">{{ $order->number }}</a></td>
                    <td class="hidden px-5 py-4 text-sand-600 sm:table-cell">{{ $order->created_at->translatedFormat('d M Y') }}</td>
                    <td class="px-5 py-4"><x-badge :color="$order->status->color()">{{ $order->status->label() }}</x-badge></td>
                    <td class="px-5 py-4 text-right font-medium">{{ format_mad($order->total) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
