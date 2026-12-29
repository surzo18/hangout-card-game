<header>
    <div class="container">
        <div class="main-header">
            <div class="main-header-container">

                @include('components.hangout-vertical-logo')

                @auth
                    @if(Auth::user()->isAdmin())
                        <x-common.link
                            class="btn btn-warning admin-button"
                            href="{{ route(\App\Support\Constants\RouteNames\Admin\RouteNamesAdmin::DASHBOARD) }}"
                        >
                            @lang('Admin Dashboard')
                        </x-common.link>
                    @endif
                @endauth

                <div class="right-header-nav">
                    <x-common.link
                        href="https://example.com/"
                        target="_blank"
                        title="Hangout Instagram"
                        rel="noopener noreferrer"
                        ariaLabel="Instagram"
                    >
                        @include("components.icons.instagram")
                        <span class="visually-hidden">Instagram</span>
                    </x-common.link>

                    @include('components.language-selector')
                </div>

            </div>
        </div>

        @if (Route::currentRouteName() === \App\Support\Constants\RouteNames\RouteNamesPublic::HOME)
            @include('components.navigations.main-navigation')
        @endif
    </div>
</header>
