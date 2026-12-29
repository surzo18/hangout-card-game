@props(['order', 'statusColors'])

<div class="card my-3">
    <div class="card-header bg-primary text-white">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-receipt mr-2"></i> Order number #{{ $order->order_number }}
            </h5>
            <x-order.status-badge :status="$order->status" :statusColors="$statusColors"/>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Order ID:</strong> {{ $order->id }}</p>
                <p><strong>Payment:</strong> {{ $order->payment_method->label() }}</p>
            </div>
            <div class="col-md-6">
                @php
                    $amountClass = $order->order_total_price >= 0 ? 'text-success' : 'text-danger';
                @endphp
                <p><strong>Total Amount:</strong>
                    <span class="fw-bold {{ $amountClass }}">€{{ number_format($order->order_total_price, 2) }}</span>
                </p>
            </div>
        </div>
        @props(['order', 'statusColors'])

        <h5 class="mb-3 mt-4"><i class="fas fa-box"></i> Ordered Products</h5>
        <table class="table">
            <thead>
            <tr>
                <th>Product</th>
                <th class="text-center">Quantity</th>
                <th class="text-end">Price per unit</th>
                <th class="text-end">Total</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($order->products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td class="text-center">{{ $product->pivot->quantity }}</td>
                    <td class="text-end">€{{ number_format($product->pivot->price, 2) }}</td>
                    <td class="text-end">
                        €{{ number_format($product->pivot->price * $product->pivot->quantity, 2) }}</td>
                </tr>
            @endforeach
            <tr>
                <td>Shipping ({{ $order->shipping->label }})</td>
                <td class="text-center">1</td>
                <td class="text-end">€{{ number_format($order->shipping->price, 2) }}</td>
                <td class="text-end">€{{ number_format($order->shipping->price, 2) }}</td>
            </tr>
            @if($order->payment_method === \App\Support\Enums\PaymentMethod::CASH_ON_DELIVERY && !empty($order->shipping->config['cash_on_delivery_fee']))
                <tr>
                    <td>Cash on Delivery</td>
                    <td class="text-center">1</td>
                    <td class="text-end">€{{ number_format($order->shipping->config['cash_on_delivery_fee'], 2) }}</td>
                    <td class="text-end">€{{ number_format($order->shipping->config['cash_on_delivery_fee'], 2) }}</td>
                </tr>
            @endif
            </tbody>
        </table>
        <div class="card-footer bg-light text-muted">
            <div class="d-flex justify-content-between">
            <span><i class="far fa-calendar-alt"></i> <strong>Order Date: </strong>
                <x-date :date="$order->created_at" :break="false"/>
            </span>
                <span><i class="far fa-clock"></i> <strong>Last Updated: </strong>
                <x-date :date="$order->updated_at" :break="false"/>
            </span>
            </div>
        </div>
    </div>
</div>
