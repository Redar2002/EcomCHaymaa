@props(['color' => 'gray', 'dot' => false])
@php
    // Teintes douces et lisibles (contraste AA) ; les noms correspondent aux enums OrderStatus / PaymentStatus.
    $colors = [
        'gray' => ['bg-ink-100 text-ink-700', 'bg-ink-400'],
        'amber' => ['bg-sand-100 text-camel-700', 'bg-camel-500'],
        'orange' => ['bg-sand-100 text-camel-700', 'bg-camel-500'],
        'blue' => ['bg-primary-50 text-primary-700', 'bg-primary-500'],
        'violet' => ['bg-[#EEEBF6] text-[#4F4683]', 'bg-[#7C70B8]'],
        'green' => ['bg-sage-100 text-sage-700', 'bg-sage-600'],
        'red' => ['bg-red-50 text-red-700', 'bg-red-500'],
        'rose' => ['bg-white text-ink-900 ring-1 ring-ink-900/10', 'bg-ink-900'],
        'new' => ['bg-white text-ink-900 ring-1 ring-ink-900/10', 'bg-ink-900'],
        'sale' => ['bg-primary-500 text-white', 'bg-white'],
        'primary' => ['bg-primary-500 text-white', 'bg-white'],
        'dark' => ['bg-ink-900 text-white', 'bg-white'],
    ];
    [$classes, $dotClass] = $colors[$color] ?? $colors['gray'];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-2xs font-semibold leading-none tracking-wide '.$classes]) }}>
    @if ($dot)<span class="h-1.5 w-1.5 rounded-full {{ $dotClass }}" aria-hidden="true"></span>@endif
    {{ $slot }}
</span>
