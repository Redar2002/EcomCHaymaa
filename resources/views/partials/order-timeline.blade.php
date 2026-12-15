@php use App\Enums\OrderStatus; @endphp
@if ($order->status === OrderStatus::Cancelled)
    <x-alert type="error">Cette commande a été annulée le {{ $order->cancelled_at?->translatedFormat('d F Y') }}. Pour toute question, contactez-nous.</x-alert>
@else
    <ol class="relative grid grid-cols-4 gap-2" aria-label="Suivi de la commande">
        @foreach (OrderStatus::timeline() as $step)
            @php $done = $order->hasReachedStatus($step); $current = $order->status === $step; @endphp
            <li class="relative flex flex-col items-center text-center">
                @unless ($loop->last)
                    <span class="absolute left-1/2 top-5 h-1 w-full {{ $order->hasReachedStatus(OrderStatus::timeline()[$loop->index + 1]) ? 'bg-primary-400' : 'bg-sand-200' }}" aria-hidden="true"></span>
                @endunless
                <span class="relative z-10 flex h-10 w-10 items-center justify-center rounded-full border-4 {{ $done ? 'border-primary-100 bg-primary-500 text-white' : 'border-sand-100 bg-sand-200 text-sand-500' }} {{ $current ? 'ring-4 ring-primary-200' : '' }}">
                    @if ($done)<x-icon name="check" class="h-5 w-5" />@else<span class="text-sm font-bold">{{ $loop->iteration }}</span>@endif
                </span>
                <span class="mt-2 text-xs font-semibold sm:text-sm {{ $done ? 'text-sand-900' : 'text-sand-500' }}">{{ $step->label() }}</span>
                @if ($date = $order->dateForStatus($step))
                    <span class="text-[11px] text-sand-500 sm:text-xs">{{ $date->translatedFormat('d M, H:i') }}</span>
                @endif
                <span class="sr-only">{{ $done ? '(étape franchie)' : '(à venir)' }}</span>
            </li>
        @endforeach
    </ol>
    <p class="mt-6 rounded-2xl bg-primary-50 px-4 py-3 text-center text-sm text-primary-800">{{ $order->status->description() }}</p>
@endif
