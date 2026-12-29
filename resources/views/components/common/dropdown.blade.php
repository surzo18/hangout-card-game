@props([
    'id',
    'dropdownId',
    'label' => 'Dropdown',
    'icon' => null,
    'wrapperClass' => '',
    'buttonClass' => '',
    'dropdownClass' => '',
])

<div class="dropdown {{ $wrapperClass }}" data-component="dropdown">
    <x-common.button
        :id="$id"
        class="btn btn-transparent dropdown-toggle {{$buttonClass}}"
        :title="$label"
        :customAttributes="[
            'data-dropdown-toggle' => true,
            'aria-haspopup' => 'true',
            'aria-expanded' => 'false',
            'aria-controls' => $dropdownId,
        ]"
    >
        @if($icon)
            <img src="{{ $icon }}" alt="Dropdown icon" class="dropdown-icon" />
        @endif
        <span class="visually-hidden">{{ $label }}</span>
    </x-common.button>

    <ul
        id="{{ $dropdownId }}"
        class="dropdown-menu {{ $dropdownClass }}"
        role="menu"
        data-dropdown-menu
        aria-labelledby="{{ $id }}"
        hidden
    >
        {{ $slot }}
    </ul>
</div>
