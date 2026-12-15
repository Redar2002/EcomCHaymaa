@props(['label', 'value', 'icon', 'tone' => 'primary', 'hint' => null])
@php
    // Tons doux de la charte (les anciens noms restent acceptés).
    $tones = [
        'primary' => 'bg-primary-50 text-primary-700',
        'orange' => 'bg-primary-50 text-primary-700',
        'sand' => 'bg-sand-100 text-camel-700',
        'rose' => 'bg-sand-100 text-camel-700',
        'sage' => 'bg-sage-100 text-sage-700',
        'blue' => 'bg-sage-100 text-sage-700',
        'green' => 'bg-sage-100 text-sage-700',
        'red' => 'bg-red-50 text-red-700',
    ];
@endphp
<div class="rounded-2xl bg-white p-5 shadow-ring transition hover:shadow-soft sm:p-6">
    <div class="flex items-start justify-between gap-3">
        <p class="text-sm text-ink-500">{{ $label }}</p>
        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $tones[$tone] ?? $tones['primary'] }}"><x-icon :name="$icon" class="h-[1.125rem] w-[1.125rem]" /></span>
    </div>
    <p class="mt-3 whitespace-nowrap font-display text-2xl font-medium tabular-nums tracking-tight text-ink-900 xl:text-[1.65rem]">{{ $value }}</p>
    @if ($hint)<p class="mt-1 text-xs text-ink-500">{{ $hint }}</p>@endif
</div>
