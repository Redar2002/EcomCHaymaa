<div class="rounded-3xl bg-white p-6 shadow-soft sm:p-8">
    <h2 class="text-lg font-medium">Articles</h2>
    <ul class="mt-4 divide-y divide-ink-100">
        @foreach ($order->items as $item)
            <li class="flex justify-between gap-4 py-4 text-sm">
                <div>
                    <p class="font-medium text-ink-900">{{ $item->product_name }}</p>
                    <p class="mt-0.5 text-ink-500">Taille {{ $item->size }} · {{ $item->quantity }} × {{ format_mad($item->unit_price) }}</p>
                </div>
                <p class="font-medium tabular-nums text-ink-900">{{ format_mad($item->line_total) }}</p>
            </li>
        @endforeach
    </ul>
    <dl class="mt-2 space-y-2.5 border-t border-ink-100 pt-5 text-sm">
        <div class="flex justify-between"><dt class="text-ink-500">Sous-total</dt><dd class="tabular-nums">{{ format_mad($order->subtotal) }}</dd></div>
        <div class="flex justify-between"><dt class="text-ink-500">Livraison</dt><dd class="tabular-nums">{{ (float) $order->shipping_fee > 0 ? format_mad($order->shipping_fee) : 'Offerte' }}</dd></div>
        <div class="flex items-baseline justify-between pt-2"><dt class="font-semibold text-ink-900">Total</dt><dd class="font-display text-xl font-medium tabular-nums text-ink-900">{{ format_mad($order->total) }}</dd></div>
    </dl>
    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <div class="rounded-2xl bg-cream-100 p-5 text-sm">
            <p class="flex items-center gap-2 font-semibold text-ink-900"><x-icon name="map-pin" class="h-4 w-4 text-ink-500" /> Livraison</p>
            <p class="mt-2 leading-relaxed text-ink-700">{{ $order->customer_name }}<br>{{ $order->address }}<br>{{ $order->city }}</p>
        </div>
        <div class="rounded-2xl bg-cream-100 p-5 text-sm">
            <p class="flex items-center gap-2 font-semibold text-ink-900"><x-icon name="cash" class="h-4 w-4 text-ink-500" /> Paiement</p>
            <p class="mt-2 text-ink-700">{{ $order->payment_method->label() }}</p>
            <x-badge :color="$order->payment_status->color()" class="mt-2" dot>{{ $order->payment_status->label() }}</x-badge>
        </div>
    </div>
</div>
