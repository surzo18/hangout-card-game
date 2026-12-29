<section id="testimonials">
    <div class="container">
        <div class="falling-koala-line"></div>
        <div class="falling-koala-candy-image mx-auto">
            <img src="{{ asset('assets/imgs/ilustrations/falling-candy.png') }}" alt="Falling candy koala">
        </div>

        <div class="testimonials-header d-flex justify-content-center align-items-center">
            <div class="line"></div>
            <p class="main-page-lower-header">@lang('home.testimonials')</p>
            <div class="line"></div>
        </div>

        @include('components.testimonials')

        <div class="testimonials-bottom-container position-relative mt-5">
            <span class="us-reviews-text">@lang('home.us when we see your reviews')</span>
            <div class="boner-dog-image">
                <img src="{{ asset('assets/imgs/ilustrations/boner-dog.png') }}" alt="Falling candy koala">
            </div>
            <div class="long-arrow-image">
                <img src="{{ asset('assets/imgs/misc/long-arrow.svg') }}" alt="Falling candy koala">
            </div>
        </div>
    </div>
</section>
