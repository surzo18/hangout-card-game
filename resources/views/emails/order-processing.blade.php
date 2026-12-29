@extends('emails._layout')

@section('title', __('emails.order_processing.title'))

@section('content')
    <h1>{{ __('emails.order_processing.heading') }}</h1>
    <div class="message">
        <p>{{ __('emails.order_processing.greeting', [
            'name' => $order->firstname,
            'surname' => $order->surname
        ]) }}</p>

        <p>{{ __('emails.order_processing.message', ['order_number' => $order->order_number]) }}</p>

        <p>{{ __('emails.order_processing.products_title') }}</p>
        <ul class="fw-bold">
            @foreach ($order->products as $product)
                <li>{{ $product->pivot->quantity }}x {{ $product->name }}</li>
            @endforeach
        </ul>

        <p class="fw-bold">
            {{ __('emails.order_processing.total') }}:
            {{ $order->order_total_price }} {{$order->currency}}
        </p>

        <p>{{ __('emails.order_processing.info') }}</p>
        <p class="text-center mb-0">{{ __('emails.order_processing.thank_you') }}</p>
    </div>
@endsection
