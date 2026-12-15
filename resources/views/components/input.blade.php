@props(['name', 'label' => null, 'type' => 'text', 'value' => null, 'hint' => null, 'id' => null, 'bag' => 'default'])
@php
    $id = $id ?? 'f_'.str_replace(['[', ']', '.'], '_', $name);
    $dotted = str_replace(['[', ']'], ['.', ''], $name);
    $error = $errors->getBag($bag)->first($dotted);
    $old = $type === 'password' ? null : old($dotted, $value);
@endphp
<div {{ $attributes->only('class') }}>
    @if ($label)
        <label for="{{ $id }}" class="form-label">{{ $label }}@if ($attributes->has('required'))<span class="text-primary-500"> *</span>@endif</label>
    @endif
    <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ $old }}"
           {{ $attributes->except('class')->merge(['class' => 'form-control'.($error ? ' border-red-400 focus:border-red-400 focus:ring-red-200' : '')]) }}
           @if ($error) aria-invalid="true" aria-describedby="{{ $id }}_error" @endif>
    @if ($hint && ! $error)<p class="mt-1 text-xs text-sand-600">{{ $hint }}</p>@endif
    @if ($error)<p id="{{ $id }}_error" class="mt-1 text-xs font-medium text-red-600">{{ $error }}</p>@endif
</div>
