@props(['label', 'value', 'icon', 'tone' => 'orange', 'hint' => null])
@php
    $tones = ['orange' => 'bg-primary-50 text-primary-600', 'rose' => 'bg-rose-50 text-rose-500', 'green' => 'bg-emerald-50 text-emerald-600', 'red' => 'bg-red-50 text-red-600', 'blue' => 'bg-sky-50 text-sky-600'];
@endphp
<div class="flex items-center gap-4 rounded-3xl bg-white p-5 shadow-soft">
    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl {{ $tones[$tone] ?? $tones['orange'] }}"><x-icon :name="$icon" class="h-6 w-6" /></span>
    <div class="min-w-0">
        <p class="text-sm text-sand-600">{{ $label }}</p>
        <p class="whitespace-nowrap font-display text-lg font-semibold text-sand-900 xl:text-xl">{{ $value }}</p>
        @if ($hint)<p class="text-xs text-sand-500">{{ $hint }}</p>@endif
    </div>
</div>
