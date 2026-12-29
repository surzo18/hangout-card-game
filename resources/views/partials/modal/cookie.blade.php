<div id="cookie-modal" class="cookie-modal d-none">
    <p class="cookie-header mb-3">@lang('cookie.header')</p>
    <p class="cookie-text mb-2">@lang('cookie.message')</p>
    <div class="cookie-actions d-flex flex-nowrap justify-content-between">
        <a class="cookie-href" href="{{ route('cookie-policy') }}">@lang('cookie.privacy_policy')</a>
        <button class="cookie-btn btn btn-success">@lang('cookie.accept')</button>
    </div>
</div>
