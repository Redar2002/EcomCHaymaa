<div class="rounded-3xl bg-white p-5 shadow-soft">
    @if ($summary->hasFreeShipping())
        <p class="flex items-center gap-2 text-sm font-semibold text-emerald-700"><x-icon name="check-circle" class="h-5 w-5" /> Bravo ! La livraison vous est offerte.</p>
    @else
        <p class="text-sm text-sand-700">Plus que <strong class="text-primary-600">{{ format_mad($summary->remainingForFreeShipping()) }}</strong> pour profiter de la livraison gratuite.</p>
    @endif
    <div class="mt-3 h-2.5 overflow-hidden rounded-full bg-sand-200" role="progressbar" aria-valuenow="{{ $summary->freeShippingProgress() }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progression vers la livraison gratuite">
        <div class="h-full rounded-full bg-brand-gradient transition-all duration-500" style="width: {{ $summary->freeShippingProgress() }}%"></div>
    </div>
</div>
