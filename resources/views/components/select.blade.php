@props(['name', 'label' => null, 'options' => [], 'value' => null, 'placeholder' => null, 'id' => null, 'hint' => null])
@php
    $id = $id ?? 'f_'.str_replace(['[', ']', '.'], '_', $name);
    $error = $errors->first($name);
    $selected = (string) old($name, $value instanceof \BackedEnum ? $value->value : $value);
@endphp
<div {{ $attributes->only('class') }}>
    @if ($label)
        <label for="{{ $id }}" class="form-label">{{ $label }}@if ($attributes->has('required'))<span class="text-camel-600" aria-hidden="true"> *</span>@endif</label>
    @endif
    <select id="{{ $id }}" name="{{ $name }}" {{ $attributes->except('class')->merge(['class' => 'form-control pr-10'.($error ? ' form-control-invalid' : '')]) }} @if ($error) aria-invalid="true" @endif>
        @if ($placeholder !== null)<option value="">{{ $placeholder }}</option>@endif
        @foreach ($options as $optValue => $optLabel)
            <option value="{{ $optValue }}" @selected($selected === (string) $optValue)>{{ $optLabel }}</option>
        @endforeach
        {{ $slot }}
    </select>
    @if ($hint && ! $error)<p class="form-hint">{{ $hint }}</p>@endif
    @if ($error)<p class="form-error">{{ $error }}</p>@endif
</div>
