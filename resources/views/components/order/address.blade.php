@props(['type', 'order', 'icon'])

@php
    use App\Support\Enums\AddressType;use App\Support\Enums\ShippingMethod;

    $isShipping = $type === AddressType::SHIPPING;
@endphp

<div class="card mb-4">
    <div class="card-header bg-secondary text-white">
        <i class="{{ $icon }} mr-2"></i> {{ $type->label() }}
    </div>
    <div class="card-body">
        @if($isShipping)
            <p><strong>Delivery Type:</strong> {{ $order->shipping->label ?? 'Not specified' }}</p>
        @endif
            @if ($isShipping && $order->shipping->name == \App\Support\Enums\ShippingMethod::PACKETA_PICKUP_POINT)
            <p><strong>Pickup Location:</strong> {{ $order->zbox_name ?? 'Not provided' }}</p>
            <p><strong>Pickup ID:</strong> {{ $order->zbox_id ?? 'Not provided' }}</p>
        @else
            <p><strong>Street:</strong> {{ $order->street ?? 'Not provided' }}</p>
            <p><strong>House Number:</strong> {{ $order->house_number ?? 'Not provided' }}</p>
            <p><strong>City:</strong> {{ $order->city ?? 'Not provided' }}</p>
            <p><strong>Postal Code:</strong> {{ $order->postal_code ?? 'Not provided' }}</p>
            <p><strong>Country:</strong> {{ $order->country ?? 'Not provided' }}</p>
        @endif
    </div>
</div>
