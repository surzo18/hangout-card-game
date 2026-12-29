<footer>
    <div class="main-footer">
        <div class="container d-flex flex-column flex-md-row align-items-center align-items-md-start justify-content-md-between">

            <div class="footer-menu-container d-flex flex-column align-items-start mt-4 mt-md-0 mb-5 order-1 order-md-0">
                <div class="d-flex flex-column align-items-start mb-4">
                    <p class="text-white fw-bold">@lang('footer.Contact')</p>
                    <p class="hangout-footer-text">Demo store</p>
                    <p class="hangout-footer-text">@lang('footer.Email')</p>
                </div>

                @include('components.navigations.footer-navigation')
            </div>

            <div class="text-center order-0 order-md-1 d-md-flex flex-column align-items-center">
                <p class="social-media-header">@lang('footer.Social Media')</p>
                @include('components.social-icons')
                <div class="line d-xl-none"></div>
            </div>
        </div>

        <div class="d-flex justify-content-center">
            <p class="hangout-footer-text mb-5 mx-md-auto">©{{ date('Y') }}, Hangout s.r.o.</p>
        </div>
    </div>

    @if(env('APP_ENV') === 'test')
        <div class="test-footer-indicator">
            Test Enviroment
        </div>
    @endif
</footer>
