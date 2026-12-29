@props([
    'name',
    'label',
    'options' => [],
    'placeholder' => 'Select an option',
    'default' => null
])

<div class="mb-3">
    <label for="{{ $name }}" class="form-label fw-bold">{{ $label }}</label>
    <select
        id="{{ $name }}"
        name="{{ $name }}"
        class="form-control @error($name) is-invalid @enderror"
    >
        <option value="">{{ $placeholder }}</option>
        @foreach($options as $value => $text)
            <option value="{{ $value }}" {{ ($default == $value) ? 'selected' : '' }}>
                {{ $text }}
            </option>
        @endforeach
    </select>

    @error($name)
    <div class="invalid-feedback">
        {{ $message }}
    </div>
    @enderror
</div>
