@props([
    'name',
    'label',
    'placeholder' => '',
    'value' => ''
])

<div class="mb-3">
    <label for="{{ $name }}" class="form-label fw-bold">{{ $label }}</label>
    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        class="form-control @error($name) is-invalid @enderror"
        placeholder="{{ $placeholder }}"
        rows="10"
    >{{ old($name, request($name, $value)) }}</textarea>

    @error($name)
    <div class="invalid-feedback">
        {{ $message }}
    </div>
    @enderror
</div>
