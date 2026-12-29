@props([
    'date',
    'break' => true,
])

<span>
    <i class="far fa-calendar-alt"></i> {{ $date->format('d.m.Y') }}
    @if($break) <br> @else &nbsp @endif
    <i class="far fa-clock"></i> {{ $date->format('H:i') }}
</span>
