@props([
    'product',
    'quantity' => 1,
])

<div id="order-detail" class="d-flex justify-content-start align-items-center mb-5">
    <div class="order-product-preview mr-3">
        <img src="{{ asset('assets/imgs/mockups/playing-cards.png') }}" alt="{{ $product->name }}">
    </div>

    <div class="d-flex justify-content-between flex-grow-1">
        <div>
            <p class="text-white order-product-name mb-0">
                {{ $product->name }}
                <small>({{ $product->price }} €/ks)</small>
            </p>
            <p class="text-white order-product-description mb-0">@lang('payment.quantity')</p>
            <p class="text-white order-product-description mb-0 js-total" data-unit-price="{{ $product->price }}">
                Total: {{ $product->price * $quantity }}€
            </p>
        </div>

        <div class="d-flex flex-column flex-md-row align-items-center justify-content-center order-quantity">
            <div class="js-order-counter text-center" data-product-id="{{ $product->id }}">
                <span class="js-quantity mx-auto fw-bold">{{ $quantity }}ks</span>

                <x-form.input
                    type="hidden"
                    name="products[0][id]"
                    :value="$product->id"
                />
                <x-form.input
                    type="hidden"
                    name="products[0][quantity]"
                    :value="$quantity"
                    class="product-quantity"
                />

                <div class="ml-md-1">
                    <button type="button" data-quantity-change="1">+</button>
                    <button type="button" data-quantity-change="-1">-</button>
                </div>
            </div>
        </div>
    </div>
</div>
