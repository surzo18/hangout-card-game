<div class="off-offer-modal-overlay" id="offOfferModalOverlay">
    <div class="off-offer-modal" id="offOfferModal">
        <div class="offer-modal-container position-relative">
            <div id="closeModalIcon" class="icon-close-container">
                @include('components.icons.close')
            </div>

            <p class="off-modal-header">{{!$presenter->setting(\App\Support\Enums\SettingsEnum::DISCOUNTS_ENABLED->value) ? __('offerModal.Stay up to date!') : __('offerModal.Go Wild with 10% Off!')}}</p>

            <p class="off-modal-offer-text">{{!$presenter->setting(\App\Support\Enums\SettingsEnum::DISCOUNTS_ENABLED->value) ? __('offerModal.We are preparing an exciting new expansion.') : __('offerModal.Join the pack and enjoy 10% off your next purchase!')}}</p>
            <p class="off-modal-call-to-action">{{!$presenter->setting(\App\Support\Enums\SettingsEnum::DISCOUNTS_ENABLED->value) ? __('offerModal.Enter your email to stay in touch:') : __('offerModal.Enter your email to claim your discount now:')}}</p>

            <div class="d-flex justify-content-center mb-2">
                <div class="dog-coin-image">
                    <img src="{{ asset('assets/imgs/ilustrations/gold-mountain.png') }}"
                         alt="Hangout dog coin mountain">
                </div>
                @include('components.forms.offer-form')
            </div>
        </div>
    </div>
</div>
