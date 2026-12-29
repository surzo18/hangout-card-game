@php($product = $presenter->getViewModel()->product)

@if($product)
    <div class="price-box">
        <div class="d-flex align-items-center justify-content-center">
            <span class="original-price mr-2">{{ intval($product->original_price) }}€</span>
            <span class="discounted-price">{{ intval($product->price) }}€</span>
        </div>
    </div>
@endif
