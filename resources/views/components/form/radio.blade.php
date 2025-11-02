@props(['name', 'options' => [], 'checked' => null])

@php
    $current = old($name, $checked);
@endphp

@foreach ($options as $key => $label)
    @php
        $id = $name . '_' . $key;
    @endphp

    <div class="form-check">
        <input type="radio" name="{{ $name }}" id="{{ $id }}" value="{{ $key }}"
            @checked((string) $current === (string) $key) class="form-check-input {{ $errors->has($name) ? 'is-invalid' : '' }}">
        <label for="{{ $id }}" class="form-check-label">{{ $label }}</label>
    </div>
@endforeach

@error($name)
    <div class="invalid-feedback d-block">
        {{ $message }}
    </div>
@enderror
