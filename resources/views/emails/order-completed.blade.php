@extends('emails._layout')

@section('title', __('emails.order_completed.title'))

@section('content')
    <h1>{{ __('emails.order_completed.heading') }}</h1>
    <div class="message">
        <p>{{ __('emails.order_completed.greeting', ['name' => $order->firstname, 'surname' => $order->surname]) }}</p>
        <p>{{ __('emails.order_completed.message', ['order_number' => $order->order_number]) }}</p>

        <p>{{ __('emails.order_completed.products_title') }}</p>
        <ul class="fw-bold">
            @foreach ($order->products as $product)
                <li>{{ $product->pivot->quantity }}x {{ $product->name }}</li>
            @endforeach
        </ul>

        <p class="fw-bold">
            {{ __('emails.order_completed.total') }}:
            {{ number_format($order->payment?->amount ?? $order->order_total_price / 100, 2) }} {{ $order->currency }}
        </p>

        <p>{{ __('emails.order_completed.info') }}</p>
        <p class="text-center mb-0">{{ __('emails.order_completed.thank_you') }}</p>
    </div>
@endsection
