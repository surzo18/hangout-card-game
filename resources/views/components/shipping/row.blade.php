@props(['item'])

@php
    $shipping = $item;
@endphp

<tr class="text-center">
    <td>{{ $shipping->label }}</td>
    <td>{{ $shipping->price }} {{ $shipping->currency }}</td>
    <td>{{ $shipping->is_active ? 'Áno' : 'Nie' }}</td>
    <td>
        <a href="{{ route('admin.shippings.edit', $shipping->id) }}" class="btn btn-warning btn-sm text-white">
            <i class="fas fa-edit"></i> Upraviť
        </a>
    </td>
</tr>
