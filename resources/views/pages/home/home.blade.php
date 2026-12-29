@extends('layouts.default')

@section('content')

    @include('pages.home.sections.hangout-entry')

    <div class="container-xxl px-0 mx-auto">
        @include('pages.home.sections.vertical-video')
        @include('pages.home.sections.buy-now')
        @include('pages.home.sections.follow-us')
        @include('pages.home.sections.reading-sucks')
        @include('pages.home.sections.testimonials')
        @include('pages.home.sections.subscribe')
    </div>

    @include('components.modal.get_off_offer_modal')
@endsection
