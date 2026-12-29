@props([
    'type' => 'button',
    'id' => '',
    'name' => '',
    'value' => '',
    'disabled' => false,
    'onclick' => '',
    'class' => '',
    'style' => '',
    'title' => '',
    'customAttributes' => [],
])

<button
    type="{{ $type }}"
    @if($id) id="{{ $id }}" @endif
    class="btn {{ $class }}"
    @if($style) style="{{ $style }}" @endif
    @if($name) name="{{ $name }}" @endif
    @if($value) value="{{ $value }}" @endif
    @if($disabled) disabled @endif
    @if($onclick) onclick="{{ $onclick }}" @endif
    @if($title) title="{{ $title }}" @endif
    @foreach($customAttributes as $key => $value)
        {{ $key }}="{{ $value }}"
    @endforeach
>
    {{ $slot ?? 'Button' }}
</button>
