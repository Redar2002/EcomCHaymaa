@props(['type' => 'info', 'dismissible' => false, 'title' => null])
@php
    $styles = [
        'success' => ['border-sage-300 bg-sage-50 text-sage-700', 'check-circle'],
        'error' => ['border-red-200 bg-red-50 text-red-800', 'alert'],
        'warning' => ['border-sand-300 bg-sand-50 text-camel-700', 'alert'],
        'info' => ['border-primary-200 bg-primary-50 text-primary-800', 'info'],
    ];
    [$classes, $icon] = $styles[$type] ?? $styles['info'];
@endphp
<div x-data="{ show: true }" x-show="show" x-transition.opacity role="{{ $type === 'error' ? 'alert' : 'status' }}"
     {{ $attributes->merge(['class' => 'flex items-start gap-3 rounded-xl border px-4 py-3.5 text-sm '.$classes]) }}>
    <x-icon :name="$icon" class="mt-px h-5 w-5 shrink-0" />
    <div class="flex-1 leading-relaxed">
        @if ($title)<p class="font-semibold">{{ $title }}</p>@endif
        {{ $slot }}
    </div>
    @if ($dismissible)
        <button type="button" @click="show = false" class="-m-1 rounded-md p-1 opacity-60 transition hover:opacity-100" aria-label="Fermer"><x-icon name="x" class="h-4 w-4" /></button>
    @endif
</div>
