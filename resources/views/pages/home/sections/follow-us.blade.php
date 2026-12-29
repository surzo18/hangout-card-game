<section id="follow-us">
    <div class="container">
        <div
            class="d-md-flex justify-content-start align-items-center justify-content-md-between justify-content-xxl-between mb-md-3">
            <div class="d-md-flex flex-column">
                <div class="d-flex flex-column align-items-end align-items-md-start">
                    <p class="main-page-upper-header">@lang("home.Don't forget to")</p>
                    <p class="main-page-lower-header">@lang("home.FOLLOW US")</p>
                </div>

                <div
                    class="d-flex align-items-center justify-content-md-center justify-content-between mt-md-4 mt-xl-5">
                    <div class="d-flex align-items-center justify-content-center flex-sm-grow-1">
                        @include('components.social-icons')
                    </div>

                    <div class="kangaroo-fishing d-md-none flex-grow-1">
                        <img src="{{asset('assets/imgs/ilustrations/fishing.gif')}}" class="d-md-none" alt="Hangout Fishing Kangaroo" width="854" height="854">
                    </div>
                </div>
            </div>

            <div class="kangaroo-fishing-desktop d-none d-md-block">
                <img src="{{asset('assets/imgs/ilustrations/fishing.gif')}}" class="d-none d-md-block" alt="Hangout Fishing Kangaroo" width="854" height="854">
            </div>
        </div>
    </div>
</section>
