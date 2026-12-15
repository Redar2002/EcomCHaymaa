<div class="overflow-hidden rounded-3xl bg-white shadow-soft">
    <table class="table-base">
        <thead>
            <tr>
                <th scope="col">Commande</th>
                <th scope="col" class="hidden sm:table-cell">Date</th>
                <th scope="col">Statut</th>
                <th scope="col" class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr class="group relative">
                    <td><a href="{{ route('account.orders.show', $order) }}" class="font-medium text-ink-900 after:absolute after:inset-0 group-hover:text-primary-700">{{ $order->number }}</a>
                        <span class="mt-0.5 block text-xs text-ink-500 sm:hidden">{{ $order->created_at->translatedFormat('d M Y') }}</span></td>
                    <td class="hidden text-ink-500 sm:table-cell">{{ $order->created_at->translatedFormat('d M Y') }}</td>
                    <td><x-badge :color="$order->status->color()" dot>{{ $order->status->label() }}</x-badge></td>
                    <td class="text-right font-medium tabular-nums text-ink-900">{{ format_mad($order->total) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
