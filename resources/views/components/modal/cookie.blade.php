<div id="cookie-modal" class="cookie-modal d-none flex-column">
    <p class="cookie-header mb-3">@lang('cookie.header')</p>
    <p class="cookie-text">@lang('cookie.message')
        <a class="cookie-href" href="{{ route('cookie-policy') }}">@lang('cookie.privacy_policy')</a>.
    </p>
    <div class="form-check text-black mt-2">
        <input class="form-check-input" type="checkbox" id="analytics-cookies">
        <label class="form-check-label" for="analytics-cookies">@lang('cookie.analytics')</label>
    </div>
    <div class="form-check text-black mb-3">
        <input class="form-check-input" type="checkbox" id="marketing-cookies">
        <label class="form-check-label" for="marketing-cookies">@lang('cookie.marketing')</label>
    </div>
    <div class="cookie-actions d-flex gap-2 flex-wrap">
        <button class="cookie-accept-all btn btn-success">@lang('cookie.accept_all')</button>
        <button class="cookie-reject-all btn btn-secondary">@lang('cookie.reject_all')</button>
        <button class="cookie-save btn btn-primary ms-auto">@lang('cookie.save_preferences')</button>
    </div>
</div>
