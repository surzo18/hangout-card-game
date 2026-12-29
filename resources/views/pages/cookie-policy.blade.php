@extends('layouts.default')

@section('title')
    @lang('cookie.cookie_policy_title')
@endsection

@section('content')
    <div class="privacy-policy-page container py-5 px-4">
        <h1 class="privacy-header color-primary mb-5 text-center">@lang('cookie.cookie_policy_title')</h1>

        <div class="mb-5">
            <h2 class="privacy-header color-primary">@lang('cookie.introduction_title')</h2>
            <p class="privacy-text color-white fw-500">@lang('cookie.introduction_text')</p>
        </div>

        <div class="mb-5">
            <h2 class="privacy-header color-primary">@lang('cookie.information_we_collect_title')</h2>
            <p class="privacy-text color-white fw-500">@lang('cookie.information_we_collect_text')</p>
            <ul class="privacy-text color-white fw-500">
                <li>@lang('cookie.personal_data')</li>
                <li>@lang('cookie.usage_data')</li>
                <li>@lang('cookie.cookies_data')</li>
            </ul>
        </div>

        <div class="mb-5">
            <h2 class="privacy-header color-primary">@lang('cookie.cookie_policy_categories')</h2>
            <ul class="privacy-text color-white fw-500">
                <li>@lang('cookie.cookie_policy_necessary')</li>
                <li>@lang('cookie.cookie_policy_analytics')</li>
                <li>@lang('cookie.cookie_policy_marketing')</li>
            </ul>
            <p class="privacy-text color-white fw-500 mt-2">@lang('cookie.cookie_policy_change')</p>
        </div>

        <div class="mb-5">
            <h2 class="privacy-header color-primary">@lang('cookie.how_we_use_information_title')</h2>
            <p class="privacy-text color-white fw-500">@lang('cookie.how_we_use_information_text')</p>
            <ul class="privacy-text color-white fw-500">
                <li>@lang('cookie.use_personalization')</li>
                <li>@lang('cookie.use_improvement')</li>
                <li>@lang('cookie.use_transactions')</li>
                <li>@lang('cookie.use_communication')</li>
                <li>@lang('cookie.use_security')</li>
            </ul>
        </div>

        <div class="mb-5">
            <h2 class="privacy-header color-primary">@lang('cookie.how_we_protect_information_title')</h2>
            <p class="privacy-text color-white fw-500">@lang('cookie.how_we_protect_information_text')</p>
        </div>

        <div class="mb-5">
            <h2 class="privacy-header color-primary">@lang('cookie.third_party_disclosure_title')</h2>
            <p class="privacy-text color-white fw-500">@lang('cookie.third_party_disclosure_text')</p>
        </div>

        <div class="mb-5">
            <h2 class="privacy-header color-primary">@lang('cookie.your_consent_title')</h2>
            <p class="privacy-text color-white fw-500">@lang('cookie.your_consent_text')</p>
        </div>

        <div class="mb-5">
            <h2 class="privacy-header color-primary">@lang('cookie.changes_to_policy_title')</h2>
            <p class="privacy-text color-white fw-500">@lang('cookie.changes_to_policy_text')</p>
        </div>

        <div class="mb-5">
            <h2 class="privacy-header color-primary">@lang('cookie.contact_us_title')</h2>
            <p class="privacy-text color-white fw-500">@lang('cookie.contact_us_text')</p>
        </div>
    </div>
@endsection
