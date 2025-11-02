@props(['type' => 'text', 'name', 'value' => '', 'label' => false])

@if ($label)
    <label for="{{ $name }}">{{ $label }}</label>
@endif

@php
    $inputValue = old($name, $value);
    if (is_array($inputValue)) {
        $inputValue = implode(', ', $inputValue); // or whatever format fits your case
    }
@endphp

<input type="{{ $type }}" name="{{ $name }}" value="{{ $inputValue }}"
    {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($name)]) }} />

@error($name)
    <div class="invalid-feedback">
        {{ $message }}
    </div>
@enderror
