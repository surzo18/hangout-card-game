@extends('layouts.default')

@section('content')

    <section class="container py-5">
        <h2 class="text-center text-white mb-3">@lang('payment.order')</h2>

        <form data-validate-form
              method="POST"
              action="{{ route('order.personal-details-step', $presenter->getViewModel()->order->id) }}"
              id="hangout-add-email-form"
              class="d-flex flex-column mx-auto">

            @csrf
            <x-form.input
                name="id"
                type="hidden"
                :value="$presenter->getViewModel()->order->id"
            />

            <x-order.product-preview :product="$presenter->getViewModel()->product" />

            <h5 class="text-white">@lang('payment.personal_info')</h5>
            <div class="d-flex">
                <div class="d-flex flex-column mr-5">
                    <x-form.input
                        name="firstname"
                        :label="__('payment.first_name')"
                        :placeholder="__('payment.first_name')"
                        :value="$presenter->getViewModel()->order->firstname ?? ''"
                        required
                    />
                </div>

                <div class="d-flex flex-column">
                    <x-form.input
                        name="surname"
                        :label="__('payment.last_name')"
                        :placeholder="__('payment.last_name')"
                        :value="$presenter->getViewModel()->order->surname ?? ''"
                        required
                    />
                </div>
            </div>

            <x-form.input
                name="email"
                :label="__('payment.email')"
                :placeholder="__('payment.email')"
                :value="$presenter->getViewModel()->order->email ?? ''"
                type="email"
                required
                readonly
            />

            <x-form.input
                name="phone"
                :label="__('payment.phone')"
                :placeholder="__('payment.enter_number')"
                :value="$presenter->getViewModel()->order->phone ?? ''"
                required
            />

            <div class="mt-3">
                <h5 class="text-white">@lang('payment.delivery_info')</h5>

                <x-form.input
                    name="street"
                    :label="__('payment.street')"
                    :placeholder="__('payment.street')"
                    :value="$presenter->getViewModel()->order->street ?? ''"
                    required
                />


                <x-form.input
                    name="house_number"
                    :label="__('payment.house_number')"
                    :placeholder="__('payment.house_number')"
                    :value="$presenter->getViewModel()->order->house_number ?? ''"
                    required
                />

                <x-form.input
                    name="city"
                    :label="__('payment.city')"
                    :placeholder="__('payment.city')"
                    :value="$presenter->getViewModel()->order->city ?? ''"
                    required
                />

                <x-form.input
                    name="postal_code"
                    :label="__('payment.postal_code')"
                    :placeholder="__('payment.postal_code')"
                    :value="$presenter->getViewModel()->order->postal_code ?? ''"
                    required
                />


                <x-form.input
                    name="country"
                    :label="__('payment.country')"
                    :value="__('payment.slovakia')"
                    readonly
                    required
                />

            </div>

            <x-form.checkbox
                name="agree_terms"
                :label="__('payment.agree_terms', ['route' => route(\App\Support\Constants\RouteNames\RouteNamesPublic::TERMS)])"
                required
            />

            <x-form.checkbox
                name="confirm_age"
                :label="__('payment.confirm_age')"
                required
            />

            <x-form.checkbox
                name="subscribe_newsletter"
                :label="__('payment.agree_marketing')"
            />

            <div class="mt-3">
                <h4 class="text-white mb-3">@lang('payment.select_payment_method')</h4>
                <div class="form-check text-white">
                    <input class="form-check-input" type="radio" id="payment-card" name="payment_method"
                           value="{{ \App\Support\Enums\PaymentMethod::CARD->value }}" checked>
                    <label class="form-check-label" for="payment-card">
                        @lang('payment_methods.card')
                    </label>
                </div>
                {{--
                <div class="form-check text-white">
                    <input class="form-check-input" type="radio" id="payment-cod" name="payment_method"
                           value="{{ \App\Support\Enums\PaymentMethod::CASH_ON_DELIVERY->value }}">
                    <label class="form-check-label" for="payment-cod">
                        @lang('payment_methods.cash_on_delivery')
                        @php
                            $codShipping = $presenter->getViewModel()->shippings->firstWhere('name', 'packeta_cash_on_delivery');
                            $codFee = $codShipping->config['cash_on_delivery_fee'] ?? null;
                        @endphp
                        @if($codFee)
                            ({{ number_format($codFee, 2) }}€)
                        @endif
                    </label>
                </div>
                --}}
            </div>

            @include('components.shipping')

            @if ($errors->any())
                <div class="alert alert-danger text-center">
                    <ul class="my-0 ps-0">
                        @foreach ($errors->all() as $error)
                            <li class="my-1">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <x-common.button
                type="submit"
                class="btn-success"
                :customAttributes="[
                    'data-payment-button' => true,
                    'data-text-payment' => __('payment.proceed_to_payment'),
                    'data-text-order' => __('payment.place_order'),
                ]"
            >
                @lang('payment.proceed_to_payment')
            </x-common.button>
        </form>
    </section>
@endsection
