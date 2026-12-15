@php use App\Enums\OrderStatus; @endphp
@if ($order->status === OrderStatus::Cancelled)
    <x-alert type="error">Cette commande a été annulée le {{ $order->cancelled_at?->translatedFormat('d F Y') }}. Pour toute question, contactez-nous.</x-alert>
@else
    <ol class="relative grid grid-cols-4 gap-2" aria-label="Suivi de la commande">
        @foreach (OrderStatus::timeline() as $step)
            @php $done = $order->hasReachedStatus($step); $current = $order->status === $step; @endphp
            <li class="relative flex flex-col items-center text-center" @if ($current) aria-current="step" @endif>
                @unless ($loop->last)
                    <span class="absolute left-1/2 top-[1.125rem] h-px w-full {{ $order->hasReachedStatus(OrderStatus::timeline()[$loop->index + 1]) ? 'bg-primary-500' : 'bg-ink-200' }}" aria-hidden="true"></span>
                @endunless
                <span class="relative z-10 flex h-9 w-9 items-center justify-center rounded-full text-sm font-semibold
                             {{ $done ? 'bg-primary-500 text-white' : 'bg-white text-ink-400 ring-1 ring-ink-200' }} {{ $current ? 'ring-4 ring-primary-100' : '' }}">
                    @if ($done)<x-icon name="check" class="h-4 w-4" />@else{{ $loop->iteration }}@endif
                </span>
                <span class="mt-3 text-xs font-medium sm:text-sm {{ $done ? 'text-ink-900' : 'text-ink-500' }}">{{ $step->label() }}</span>
                @if ($date = $order->dateForStatus($step))
                    <span class="mt-0.5 text-2xs text-ink-500 sm:text-xs">{{ $date->translatedFormat('d M, H:i') }}</span>
                @endif
                <span class="sr-only">{{ $done ? '(étape franchie)' : '(à venir)' }}</span>
            </li>
        @endforeach
    </ol>
    <p class="mt-8 rounded-2xl bg-cream-100 px-5 py-4 text-center text-sm text-ink-700">{{ $order->status->description() }}</p>
@endif
