<nav aria-label="Footer navigation">
    <ul class="ps-0 mb-3">
        <li class="hangout-footer-list mb-2">
            <x-common.link
                class="hangout-footer-link"
                href="#"
                :title="__('footer.View FAQ and shipping details')"
                :customAttributes="[
                                    'aria-label' => __('footer.View FAQ and shipping details'),
                                ]"
            >
                @lang('footer.FAQ/Shipping')
            </x-common.link>
        </li>
        <li class="hangout-footer-list mb-2">
            <x-common.link
                class="hangout-footer-link"
                href="{{route('terms')}}"
                :title="__('footer.Terms and Conditions')"
                :customAttributes="[
                                    'aria-label' => __('footer.Terms and Conditions'),
                                ]"
            >
                @lang('footer.Terms and Conditions')
            </x-common.link>
        </li>
        <li class="hangout-footer-list mb-2">
            <x-common.link
                class="hangout-footer-link"
                href="{{route('cookie-policy')}}"
                :title="__('footer.Cookie Policy')"
                :customAttributes="[
                                    'aria-label' => __('footer.Cookie Policy'),
                                ]"
            >
                @lang('footer.Cookie Policy')
            </x-common.link>
        </li>
        <li class="hangout-footer-list mb-2">
            <a href="#" class="hangout-footer-link" id="cookie-settings-link" onclick="openCookieSettings()" title="@lang('footer.Cookie Settings')" aria-label="@lang('footer.Cookie Settings')">
                @lang('footer.Cookie Settings')
            </a>
        </li>
    </ul>
</nav>
