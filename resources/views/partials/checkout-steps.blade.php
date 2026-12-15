{{-- Indicateur d'étapes du tunnel : $current = 1 (panier), 2 (livraison & paiement), 3 (confirmation) --}}
@php $steps = [1 => 'Panier', 2 => 'Livraison & paiement', 3 => 'Confirmation']; @endphp
<ol class="flex items-center gap-2 text-xs sm:gap-3 sm:text-sm" aria-label="Étapes de la commande">
    @foreach ($steps as $n => $label)
        @php $done = $n < $current; $on = $n === $current; @endphp
        <li class="flex items-center gap-2 sm:gap-3" @if ($on) aria-current="step" @endif>
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-2xs font-semibold
                         {{ $done ? 'bg-primary-500 text-white' : ($on ? 'bg-ink-900 text-white' : 'bg-ink-100 text-ink-500') }}">
                @if ($done)<x-icon name="check" class="h-3.5 w-3.5" />@else{{ $n }}@endif
            </span>
            <span class="{{ $on ? 'font-semibold text-ink-900' : 'text-ink-500' }} {{ $on ? '' : 'hidden sm:inline' }}">{{ $label }}</span>
            @unless ($loop->last)<span class="h-px w-6 bg-ink-200 sm:w-10" aria-hidden="true"></span>@endunless
        </li>
    @endforeach
</ol>
