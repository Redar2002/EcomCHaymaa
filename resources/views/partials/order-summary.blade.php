<div class="rounded-3xl bg-white p-6 shadow-soft">
    <h2 class="text-lg font-semibold">Articles</h2>
    <ul class="mt-4 divide-y divide-sand-200">
        @foreach ($order->items as $item)
            <li class="flex justify-between gap-4 py-3 text-sm">
                <div>
                    <p class="font-medium">{{ $item->product_name }}</p>
                    <p class="text-sand-600">Taille {{ $item->size }} · {{ $item->quantity }} × {{ format_mad($item->unit_price) }}</p>
                </div>
                <p class="font-medium">{{ format_mad($item->line_total) }}</p>
            </li>
        @endforeach
    </ul>
    <dl class="mt-4 space-y-2 border-t border-sand-200 pt-4 text-sm">
        <div class="flex justify-between"><dt class="text-sand-600">Sous-total</dt><dd>{{ format_mad($order->subtotal) }}</dd></div>
        <div class="flex justify-between"><dt class="text-sand-600">Livraison</dt><dd>{{ (float) $order->shipping_fee > 0 ? format_mad($order->shipping_fee) : 'Offerte' }}</dd></div>
        <div class="flex justify-between text-base font-semibold"><dt>Total</dt><dd class="text-primary-600">{{ format_mad($order->total) }}</dd></div>
    </dl>
    <div class="mt-5 grid gap-4 border-t border-sand-200 pt-5 text-sm sm:grid-cols-2">
        <div>
            <p class="font-semibold">Livraison</p>
            <p class="mt-1 text-sand-700">{{ $order->customer_name }}<br>{{ $order->address }}<br>{{ $order->city }}</p>
        </div>
        <div>
            <p class="font-semibold">Paiement</p>
            <p class="mt-1 text-sand-700">{{ $order->payment_method->label() }}</p>
            <x-badge :color="$order->payment_status->color()" class="mt-1">{{ $order->payment_status->label() }}</x-badge>
        </div>
    </div>
</div>
