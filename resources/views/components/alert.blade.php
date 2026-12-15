@props(['type' => 'info', 'dismissible' => false])
@php
    $styles = [
        'success' => ['bg-emerald-50 text-emerald-800 ring-emerald-200', 'check-circle'],
        'error' => ['bg-red-50 text-red-800 ring-red-200', 'alert'],
        'warning' => ['bg-amber-50 text-amber-900 ring-amber-200', 'alert'],
        'info' => ['bg-primary-50 text-primary-800 ring-primary-200', 'info'],
    ];
    [$classes, $icon] = $styles[$type] ?? $styles['info'];
@endphp
<div x-data="{ show: true }" x-show="show" x-transition role="{{ $type === 'error' ? 'alert' : 'status' }}"
     {{ $attributes->merge(['class' => 'flex items-start gap-3 rounded-2xl px-4 py-3 text-sm ring-1 '.$classes]) }}>
    <x-icon :name="$icon" class="mt-0.5 h-5 w-5 shrink-0" />
    <div class="flex-1">{{ $slot }}</div>
    @if ($dismissible)
        <button type="button" @click="show = false" class="opacity-60 hover:opacity-100" aria-label="Fermer"><x-icon name="x" class="h-4 w-4" /></button>
    @endif
</div>
