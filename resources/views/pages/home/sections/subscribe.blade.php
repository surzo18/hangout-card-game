<section id="subscribe">
    <div class="container">
        <div class="upper-line mx-auto"></div>

        <div class="subscribe-box">
            <div class="subscribe-text-container mb-5 mb-sm-0 d-sm-flex justify-content-center">
                <div class="subscribe-hedgehog-image-pc d-none d-sm-block">
                    <img src="{{ asset('assets/imgs/ilustrations/subscribe-hedgehog.png') }}"
                         alt="Hedgehog with subscribe sign">
                </div>

                <div class="subscribe-text-container">
                    <p class="main-page-upper-header last-header">@lang('home.Last but not least')</p>
                    <p class="main-page-lower-header d-inline-block d-sm-block">@lang('home.subscribe')</p>
                    <div class="d-flex align-items-center">
                        <p class="main-page-upper-header mer-2">@lang('home.to our') &nbsp</p>
                        <p class="main-page-upper-header d-inline-block marked-text">@lang('home.NEWSLETTER')</p>
                    </div>

                    <div class="phone-kangaroo-image">
                        <img src="{{ asset('assets/imgs/ilustrations/phone.png') }}" alt="Phone kangaroo">
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-start align-items-sm-center mt-sm-3">
                <div class="subscribe-hedgehog-image d-sm-none">
                    <img src="{{ asset('assets/imgs/ilustrations/subscribe-hedgehog.png') }}"
                         alt="Hedgehog with subscribe sign">
                </div>

                @include("components.forms.subscribe-form")
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if ($errors->any())
            window.location.hash = '#subscribe';
        @endif
    });
</script>
