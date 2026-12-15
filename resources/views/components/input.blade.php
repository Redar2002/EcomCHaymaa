@props(['name', 'label' => null, 'type' => 'text', 'value' => null, 'hint' => null, 'id' => null, 'bag' => 'default', 'icon' => null])
@php
    $id = $id ?? 'f_'.str_replace(['[', ']', '.'], '_', $name);
    $dotted = str_replace(['[', ']'], ['.', ''], $name);
    $error = $errors->getBag($bag)->first($dotted);
    $old = $type === 'password' ? null : old($dotted, $value);
@endphp
<div {{ $attributes->only('class') }}>
    @if ($label)
        <label for="{{ $id }}" class="form-label">{{ $label }}@if ($attributes->has('required'))<span class="text-camel-600" aria-hidden="true"> *</span>@endif</label>
    @endif
    <div class="relative">
        @if ($icon)
            <x-icon :name="$icon" class="pointer-events-none absolute left-3.5 top-1/2 h-[1.125rem] w-[1.125rem] -translate-y-1/2 text-ink-400" />
        @endif
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ $old }}"
               {{ $attributes->except('class')->merge(['class' => 'form-control'.($icon ? ' pl-10' : '').($error ? ' form-control-invalid' : '')]) }}
               @if ($error) aria-invalid="true" aria-describedby="{{ $id }}_error" @elseif ($hint) aria-describedby="{{ $id }}_hint" @endif>
    </div>
    @if ($hint && ! $error)<p id="{{ $id }}_hint" class="form-hint">{{ $hint }}</p>@endif
    @if ($error)<p id="{{ $id }}_error" class="form-error">{{ $error }}</p>@endif
</div>
