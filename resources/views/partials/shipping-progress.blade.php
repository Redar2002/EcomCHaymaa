<div class="rounded-2xl bg-sage-50 px-5 py-4 ring-1 ring-sage-200/70">
    @if ($summary->hasFreeShipping())
        <p class="flex items-center gap-2 text-sm font-medium text-sage-700"><x-icon name="check-circle" class="h-5 w-5" /> Bravo ! La livraison vous est offerte.</p>
    @else
        <p class="flex items-center gap-2 text-sm text-ink-700"><x-icon name="truck" class="h-5 w-5 shrink-0 text-sage-600" /> <span>Plus que <strong class="font-semibold text-ink-900">{{ format_mad($summary->remainingForFreeShipping()) }}</strong> pour profiter de la livraison gratuite.</span></p>
    @endif
    <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-white" role="progressbar" aria-valuenow="{{ $summary->freeShippingProgress() }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progression vers la livraison gratuite">
        <div class="h-full rounded-full bg-primary-500 transition-all duration-500 ease-soft" style="width: {{ $summary->freeShippingProgress() }}%"></div>
    </div>
</div>
