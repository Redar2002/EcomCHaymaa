<dl class="space-y-3 text-sm">
    <div class="flex justify-between"><dt class="text-ink-500">Sous-total</dt><dd class="font-medium tabular-nums text-ink-900">{{ format_mad($summary->subtotal) }}</dd></div>
    <div class="flex justify-between">
        <dt class="text-ink-500">Livraison</dt>
        <dd class="font-medium tabular-nums text-ink-900">{!! $summary->shipping > 0 ? e(format_mad($summary->shipping)) : '<span class="text-sage-700">Offerte</span>' !!}</dd>
    </div>
    <div class="flex items-baseline justify-between border-t border-ink-100 pt-4">
        <dt class="font-semibold text-ink-900">Total <span class="font-normal text-ink-500">TTC</span></dt>
        <dd class="font-display text-2xl font-medium tabular-nums text-ink-900">{{ format_mad($summary->total()) }}</dd>
    </div>
</dl>
