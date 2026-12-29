@php
    $statusValue = is_string($status) ? $status : $status->value;
    $class = $statusColors[strtolower($statusValue)] ?? 'bg-secondary text-white';
@endphp

<span class="badge {{ $class }} px-3 py-2">
    {{ ucfirst(str_replace('_', ' ', $statusValue)) }}
</span>
