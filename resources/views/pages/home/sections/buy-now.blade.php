<section id="buy-now">
    <div class="container">
        <div class="d-flex flex-column">
            <div
                class="shop-top-container d-flex flex-column align-items-center flex-sm-row justify-content-xl-between">
                <div class="shop-card mb-4 mr-lg-4 d-sm-none d-xl-block"></div>

                <div
                    class="shop-description d-md-flex flex-md-column justify-content-md-center text-md-center px-2 px-xl-0">
                    <div class="shop-text-container text-center">
                        <p class="main-page-secondary-header-upper">Hangout</p>
                        <p class="main-page-secondary-header-lower">@lang('home.Card Game')</p>

                        <div class="d-sm-flex align-items-sm-start d-xl-block">
                            <div class="shop-card mb-4 d-none d-sm-block d-xl-none"></div>
                            <div class="main-page-paragraph-container">
                                <p class="text-paragraph-special">
                                    @lang('home.GAME_DESCRIPTION')
                                </p>
                                <div
                                    class="d-none d-sm-flex justify-content-end align-items-center flex-lg-row-reverse justify-content-lg-center flex-xl-column-reverse">
                                    @if($presenter->setting(\App\Support\Enums\SettingsEnum::ALLOW_PURCHASES->value))
                                    {{-- Don’t forget to change on second place --}}
                                        @include('components.buy-button', [
                                            'url' => route('order.email-step'),
                                            'additional_classes' => 'mr-md-3 d-none ml-lg-3 d-md-block mt-xl-3 justify-content-center'
                                        ])
                                    @else
                                        <p class="text-center text-warning mb-0 mx-3 fw-bold">@lang('home.Purchases are currently unavailable.')</p>
                                    @endif

                                    @include('components.price-box')
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="shop-actions-container mt-4 mt-sm-0">
                        <div class="mr-md-0 mb-md-3 d-sm-none">
                            @include('components.price-box')
                        </div>

                        <div class="mt-sm-3 d-md-none">
                            @if($presenter->setting(\App\Support\Enums\SettingsEnum::ALLOW_PURCHASES->value))
                                {{-- Don’t forget to change on second place --}}
                                @include('components.buy-button', [
                                    'url' => route('order.email-step'),
                                    'additional_classes' => 'mx-auto d-md-block justify-content-center'
                                ])
                            @else
                                <p class="text-center text-warning d-sm-none mb-0 fw-bold">@lang('home.Purchases are currently unavailable.')</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="line"></div>
        </div>
    </div>
</section>
