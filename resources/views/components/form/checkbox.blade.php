@props([
    'name',
    'label',
    'required' => false,
    'checked' => false,
])

<div class="form-check mb-2">
    <input
        type="checkbox"
        name="{{ $name }}"
        id="{{ $name }}"
        value="1"
        class="form-check-input @error($name) is-invalid @enderror"
        @if($required) required @endif
        @if(old($name, $checked)) checked @endif
    >

    <label for="{{ $name }}" class="form-check-label">
        {!! $label !!}
        @if($required)
            <span class="text-danger">*</span>
        @endif
    </label>

    @error($name)
    <div class="invalid-feedback d-block">
        {{ $message }}
    </div>
    @enderror
</div>
