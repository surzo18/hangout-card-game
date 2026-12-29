@extends('emails._layout')

@section('title', __('emails.order_shipped.title'))

@section('content')
    <h1>{{ __('emails.order_shipped.heading') }}</h1>
    <div class="message">
        <p>{{ __('emails.order_shipped.greeting', ['name' => $order->firstname, 'surname' => $order->surname]) }}</p>
        <p>{{ __('emails.order_shipped.message', ['order_number' => $order->order_number]) }}</p>

        <p>{{ __('emails.order_shipped.products_title') }}</p>
        <ul class="fw-bold">
            @foreach ($order->products as $product)
                <li>{{ $product->pivot->quantity }}x {{ $product->name }}</li>
            @endforeach
        </ul>

        <p class="fw-bold">
            {{ __('emails.order_shipped.total') }}:
            {{ number_format($order->payment?->amount ?? $order->order_total_price / 100, 2) }} {{ $order->currency }}
        </p>

        <p>{{ __('emails.order_shipped.info') }}</p>
        <p class="text-center mb-0">{{ __('emails.order_shipped.thank_you') }}</p>
    </div>
@endsection
