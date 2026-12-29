@props([
    'name',
    'label',
    'placeholder' => '',
    'type' => 'text',
    'value' => '',
    'required' => false,
    'readonly' => false,
    'disabled' => false,
    'class' => '',
])

<div class="@if($type !== 'hidden') mb-3 @endif">

    @if(!empty($label))
        <label for="{{ $name }}" class="form-label fw-bold">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        class="form-control {{ $class }} @error($name) is-invalid @enderror"
        placeholder="{{ $placeholder }}"
        value="{{ old($name, request($name, $value)) }}"
        @if($required) required @endif
        @if($readonly) readonly @endif
        @if($disabled) disabled @endif
    >

    @error($name)
    <div class="invalid-feedback">
        {{ $message }}
    </div>
    @enderror
</div>
