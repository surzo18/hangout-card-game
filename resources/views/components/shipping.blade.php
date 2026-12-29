<div class="shipping-options mt-3 mb-5">
    <h4 class="text-white mb-3">@lang("shipping.shipping_options")</h4>

    <div class="ps-3">
        <div class="shipping-option d-flex align-items-center mb-4">
            <div>
                <input type="radio" id="packeta-pickup" name="shipping_type"
                       value="{{ \App\Support\Enums\ShippingMethod::PACKETA_PICKUP_POINT->value }}" data-packeta-pudo="true"
                       class="hangout-form-radio mr-2 js-shipping-input" data-toggle="selector">
            </div>

            <div class="d-flex flex-column">
                <label for="packeta-pickup" class="cursor-pointer shipping-label">
                    <div class="d-flex align-items-center">
                        <div class="packeta-img mb-2 mr-3">
                            <img src="{{asset('assets/imgs/brands/packeta.png')}}" alt="packeta">
                        </div>

                        @php
                            $pudo = $presenter->getViewModel()->shippings->firstWhere('name', 'packeta_pickup_point');
                        @endphp
                        <p class="fs-5">{{ number_format($pudo?->price ?? 0, 2) }}€</p>

                    </div>
                    <h5 class="text-white">
                        📬 @lang("shipping.pickup_point")
                    </h5>
                    <p>@lang("shipping.pickup_point_description")</p>
                </label>
                <div class="packeta-selector-value text-white d-none mt-2 p-3 rounded bg-dark border border-light-subtle">
                    <div class="mb-2">
                        <p class="packeta-place fw-bold mb-0 small text-truncate"></p>
                        <p class="packeta-name mb-1 small text-truncate"></p>
                    </div>

                    <div class="d-flex flex-column align-items-start justify-content-start">
                        <x-common.link
                            href="#"
                            target="_blank"
                            rel="nofollow"
                            class="packeta-url text-white text-decoration-underline small mb-2"
                        >
                            @lang("shipping.Show Pickup Point Details")
                        </x-common.link>

                        <x-common.button
                            class="btn-sm btn-outline-light packeta-btn"
                            :customAttributes="['type' => 'button']"
                        >
                            @lang("shipping.Change Pickup Point")
                        </x-common.button>
                    </div>
                </div>
            </div>
        </div>

        <div class="shipping-option d-flex align-items-center">
            <div>
                <input type="radio" id="packeta-address" name="shipping_type"
                       value="{{ \App\Support\Enums\ShippingMethod::PACKETA_HOME_DELIVERY->value }}" data-packeta-delivery="true"
                       class="hangout-form-radio mr-2 js-shipping-input">
            </div>

            <div class="d-flex flex-column">
                <label for="packeta-address" class="cursor-pointer shipping-label">
                    <div class="d-flex align-items-center">
                        <div class="packeta-img mb-2 mr-3">
                            <img src="{{asset('assets/imgs/brands/packeta.png')}}" alt="packeta">
                        </div>
                        @php
                            $home = $presenter->getViewModel()->shippings->firstWhere('name', 'packeta_home_delivery');
                        @endphp
                        <p class="fs-5">{{ number_format($home?->price ?? 0, 2) }}€</p>
                    </div>
                    <h5 class="text-white">
                        🏠 @lang("shipping.home_delivery")
                    </h5>
                    <p>@lang("shipping.home_delivery_description")</p>
                </label>
            </div>
        </div>


        <input type="hidden" name="zbox_id" id="zbox_id" value="">
        <input type="hidden" name="zbox_name" id="zbox_name" value="">
    </div>
</div>

{{-- Packeta (Zásielkovňa) library for address selection --}}
@push('scripts')
    <script src="https://widget.packeta.com/v6/www/js/library.js"></script>
@endpush
