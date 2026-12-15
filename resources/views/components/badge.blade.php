@props(['color' => 'gray'])
@php
    $colors = [
        'gray' => 'bg-sand-200 text-sand-700',
        'orange' => 'bg-primary-100 text-primary-700',
        'rose' => 'bg-rose-100 text-rose-600',
        'amber' => 'bg-amber-100 text-amber-800',
        'blue' => 'bg-sky-100 text-sky-800',
        'violet' => 'bg-violet-100 text-violet-800',
        'green' => 'bg-emerald-100 text-emerald-800',
        'red' => 'bg-red-100 text-red-700',
        'dark' => 'bg-sand-800 text-white',
        'primary' => 'bg-primary-500 text-white',
    ];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-semibold '.($colors[$color] ?? $colors['gray'])]) }}>{{ $slot }}</span>
