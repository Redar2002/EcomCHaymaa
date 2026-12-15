<dl class="space-y-3 text-sm">
    <div class="flex justify-between"><dt class="text-sand-600">Sous-total</dt><dd class="font-medium">{{ format_mad($summary->subtotal) }}</dd></div>
    <div class="flex justify-between">
        <dt class="text-sand-600">Livraison</dt>
        <dd class="font-medium">{!! $summary->shipping > 0 ? e(format_mad($summary->shipping)) : '<span class="text-emerald-700">Offerte</span>' !!}</dd>
    </div>
    <div class="flex justify-between border-t border-sand-200 pt-3 text-base">
        <dt class="font-semibold">Total</dt><dd class="font-display text-xl font-semibold text-primary-600">{{ format_mad($summary->total()) }}</dd>
    </div>
</dl>
