@props(['variant' => 'primary', 'size' => 'md', 'href' => null, 'type' => 'submit', 'icon' => null])
@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-full font-semibold transition duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-primary-400 disabled:cursor-not-allowed disabled:opacity-60 active:scale-[.98]';
    $variants = [
        'primary' => 'bg-primary-500 text-white shadow-soft hover:bg-primary-600',
        'gradient' => 'bg-brand-gradient text-white shadow-soft hover:brightness-105',
        'secondary' => 'border border-sand-300 bg-white text-sand-800 hover:border-primary-300 hover:text-primary-600',
        'soft' => 'bg-primary-50 text-primary-700 hover:bg-primary-100',
        'ghost' => 'text-sand-700 hover:bg-sand-200/60',
        'danger' => 'bg-red-600 text-white hover:bg-red-700',
        'white' => 'bg-white text-primary-600 shadow-soft hover:bg-sand-50',
    ];
    $sizes = ['sm' => 'px-3.5 py-1.5 text-sm', 'md' => 'px-5 py-2.5 text-sm', 'lg' => 'px-7 py-3.5 text-base'];
    $classes = $base.' '.($variants[$variant] ?? $variants['primary']).' '.($sizes[$size] ?? $sizes['md']);
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<x-icon :name="$icon" class="h-4 w-4" />@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<x-icon :name="$icon" class="h-4 w-4" />@endif
        {{ $slot }}
    </button>
@endif
