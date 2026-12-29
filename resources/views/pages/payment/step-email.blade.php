@extends('layouts.default')

@section('content')

    <section class="container py-5">
        <p class="text-center text-white">
            @lang('payment.continue_shopping_prompt')
        </p>

        <form action="{{ route('order.email-submit') }}" method="post" id="hangout-add-email-form"
              class="d-flex flex-column mx-auto">
            @csrf

            <input type="email" name="email" id="email" placeholder="@lang('payment.enter_email')"
                   class="hangout-form-input form-control @error('email') is-invalid @enderror" required>

            @error('email')
            <span class="text-danger mt-1">{{ $message }}</span>
            @enderror


            <x-common.button
            class="btn btn-success"
            type="submit">
                @lang('payment.continue')
            </x-common.button>
        </form>
    </section>
@endsection
