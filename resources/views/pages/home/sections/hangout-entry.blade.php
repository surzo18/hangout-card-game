<section id="hangout-entry">
    <div class="hangout-entry-rectangle">
        <div class="hangout-lion-koala-image">
            <img src="{{asset('assets/imgs/ilustrations/lion-koala.png')}}" alt="Hangout card game lion and koala">
        </div>

        <div class="d-flex flex-column">
            <div class="order-1 order-xl-2">
                <h1 class="mb-0">
                    <a href="{{route("home")}}" class="w-100 d-flex align-items-center justify-content-center"
                       title="Hangout logo" aria-label='Go to Homepage'>
                        <img src="{{asset('assets/imgs/logo/hangout-logo-vertical-purple.svg')}}" class="secondary-logo"
                             alt="Hangout Card Game Logo alternative">
                        <span class="visually-hidden">@lang('home.Hangout Card Game')</span>
                    </a>
                </h1>

                <p class="hangout-moto">A party game for party animals.</p>
            </div>

            <div
                class="hangout-entry-buy-button-container d-flex justify-content-center align-items-center order-2 order-xl-1">
                <div class="hangout-entry-line"></div>
                <a href="#buy-now" class="btn btn-danger hangout-entry-buy-button"
                   title="@lang('home.Go to Buy now section')"
                   aria-label='@lang('home.Go to Buy now section')'>
                    @lang('home.BUY NOW')
                </a>
                <div class="hangout-entry-line"></div>
            </div>

            <div class="hangout-cover-image d-xl-none">
                <img src="{{asset('assets/imgs/ilustrations/all-animals.png')}}" alt="Hangout card game cover"
                     width="969px" height="674px">
            </div>

            <div class="d-none d-xl-block">
                <div class="unicorn-cat-image">
                    <img src="{{asset('assets/imgs/ilustrations/uni-and-cat.png')}}" alt="Hangout Unicorn and Cat">
                </div>
                <div class="drunk-parrot-image">
                    <img src="{{asset('assets/imgs/ilustrations/drunk-parrot-again.png')}}" alt="Hangout Drunk Parrot">
                </div>
                <div class="kangaroo-dog-image">
                    <img src="{{asset('assets/imgs/ilustrations/dog-with-18-sign.png')}}"
                         alt="Hangout Kangaroo and Dog">
                </div>
                <div class="wolf-popcorn-image">
                    <img src="{{asset('assets/imgs/ilustrations/wolf-popcorn.png')}}" alt="Hangout Wolf with Popcorn">
                </div>
            </div>
        </div>
    </div>
    <div class="hanging-hedgehog-image animated">
        <img src="{{asset('assets/imgs/ilustrations/hanging-hedhehog.png')}}" alt="Hangout card game hedgehog">
    </div>
</section>

