@extends('emails._layout')

@section('title', __('emails.order_created.title'))

@section('content')
    <h1>{{ __('emails.order_created.heading') }}</h1>
    <div class="message">
        <p>{{ __('emails.order_created.greeting', [
            'name' => $order->firstname,
            'surname' => $order->surname
        ]) }}</p>

        <p>{{ __('emails.order_created.message', ['order_number' => $order->order_number]) }}</p>

        <p>{{ __('emails.order_created.products_title') }}</p>
        <ul class="fw-bold">
            @foreach ($order->products as $product)
                <li>{{ $product->pivot->quantity }}x {{ $product->name }}</li>
            @endforeach
        </ul>

        <p class="fw-bold">
            {{ __('emails.order_created.total') }}:
            {{ $order->order_total_price }} {{$order->currency}}
        </p>

        <p>{{ __('emails.order_created.info') }}</p>
        <p class="text-center mb-0">{{ __('emails.order_created.thank_you') }}</p>
    </div>
@endsection
