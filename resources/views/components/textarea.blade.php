@props(['name', 'label' => null, 'value' => null, 'rows' => 4, 'id' => null, 'hint' => null])
@php
    $id = $id ?? 'f_'.$name;
    $error = $errors->first($name);
@endphp
<div {{ $attributes->only('class') }}>
    @if ($label)
        <label for="{{ $id }}" class="form-label">{{ $label }}@if ($attributes->has('required'))<span class="text-camel-600" aria-hidden="true"> *</span>@endif</label>
    @endif
    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" {{ $attributes->except('class')->merge(['class' => 'form-control resize-y'.($error ? ' form-control-invalid' : '')]) }} @if ($error) aria-invalid="true" @endif>{{ old($name, $value) }}</textarea>
    @if ($hint && ! $error)<p class="form-hint">{{ $hint }}</p>@endif
    @if ($error)<p class="form-error">{{ $error }}</p>@endif
</div>
