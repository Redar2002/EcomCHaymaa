@props(['name', 'label' => null, 'value' => null, 'rows' => 4, 'id' => null, 'hint' => null])
@php
    $id = $id ?? 'f_'.$name;
    $error = $errors->first($name);
@endphp
<div {{ $attributes->only('class') }}>
    @if ($label)
        <label for="{{ $id }}" class="form-label">{{ $label }}@if ($attributes->has('required'))<span class="text-primary-500"> *</span>@endif</label>
    @endif
    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" {{ $attributes->except('class')->merge(['class' => 'form-control'.($error ? ' border-red-400' : '')]) }}>{{ old($name, $value) }}</textarea>
    @if ($hint && ! $error)<p class="mt-1 text-xs text-sand-600">{{ $hint }}</p>@endif
    @if ($error)<p class="mt-1 text-xs font-medium text-red-600">{{ $error }}</p>@endif
</div>
