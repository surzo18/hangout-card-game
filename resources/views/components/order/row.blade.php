@props(['item'])

@php
    $order = $item;
@endphp

<tr class="text-center">
    <td>
        <a href="{{ route('admin.orders.show', $order) }}">
            {{ $order->order_number }}
        </a>
    </td>
    <td>
        <x-date :date="$order->created_at"/>
    </td>
    <td class="{{ $order->status->textClass() }}">
        {{ $order->status->label() }}
    </td>
    <td>
        {{ $order->firstname }} {{ $order->surname }}
    </td>
    <td>{{ $order->shipping->label ?? 'Not specified' }}</td>
    <td>{{ $order->payment_method->label() }}</td>
    <td>
        {{ $order->email }}
    </td>
    <td>
        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-info btn-sm text-white">
            <i class="fas fa-eye"></i> View Details
        </a>
    </td>
</tr>
