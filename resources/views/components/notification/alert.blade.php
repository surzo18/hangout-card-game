@props(['types' => ['success', 'danger', 'warning', 'info']])

@php
    $flashType = null;
    foreach ($types as $type) {
        if (session()->has($type)) {
            $flashType = $type;
            break;
        }
    }
@endphp

@if($flashType)
    <div class="alert alert-{{ $flashType }} alert-dismissible fade show" role="alert">
        {{ session($flashType) }}
    </div>
@endif
