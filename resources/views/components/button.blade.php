@props(['variant' => 'primary', 'size' => 'md', 'href' => null, 'type' => 'submit', 'icon' => null, 'iconRight' => null])
@php
    // Noms de classes écrits en entier pour que Tailwind les détecte (pas de concaténation).
    $variants = [
        'primary' => 'btn-primary', 'dark' => 'btn-dark', 'secondary' => 'btn-secondary', 'outline' => 'btn-outline',
        'soft' => 'btn-soft', 'ghost' => 'btn-ghost', 'danger' => 'btn-danger', 'light' => 'btn-light',
        // Alias rétro-compatibles
        'gradient' => 'btn-primary', 'white' => 'btn-light',
    ];
    $sizes = ['sm' => 'btn-sm', 'md' => 'btn-md', 'lg' => 'btn-lg'];
    $classes = 'btn '.($sizes[$size] ?? 'btn-md').' '.($variants[$variant] ?? 'btn-primary');
    $iconSize = $size === 'lg' ? 'h-[1.125rem] w-[1.125rem]' : 'h-4 w-4';
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<x-icon :name="$icon" :class="$iconSize" />@endif
        {{ $slot }}
        @if ($iconRight)<x-icon :name="$iconRight" :class="$iconSize.' transition-transform group-hover:translate-x-0.5'" />@endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<x-icon :name="$icon" :class="$iconSize" />@endif
        {{ $slot }}
        @if ($iconRight)<x-icon :name="$iconRight" :class="$iconSize" />@endif
    </button>
@endif
