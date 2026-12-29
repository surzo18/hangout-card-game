@props([
    'href' => '#', // The URL the link points to.
    'id' => '', // The ID attribute for the link.
    'target' => '_self', // Specifies where to open the linked document (_self, _blank, etc.).
    'rel' => '', // Specifies the relationship between the current document and the linked document.
    'class' => '', // Additional CSS classes for styling.
    'style' => '', // Inline styles for the link.
    'title' => '', // Tooltip or additional information for the link.
    'onclick' => '', // JavaScript code to execute on click.
    'customAttributes' => [], // Array of additional data-* attributes to add to the link.
])

<a
    href="{{ $href }}"
    @if($id) id="{{ $id }}" @endif
    class="hangout-link {{ $class }}"
    @if($style) style="{{ $style }}" @endif
    @if($target) target="{{ $target }}" @endif
    @if($rel) rel="{{ $rel }}" @endif
    @if($title) title="{{ $title }}" @endif
    @if($onclick) onclick="{{ $onclick }}" @endif
    @foreach($customAttributes as $key => $value)
        {{ $key }}="{{ $value }}"
    @endforeach
>
    {{ $slot ?? 'Link' }}
</a>
