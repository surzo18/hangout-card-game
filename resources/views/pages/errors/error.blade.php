@extends('layouts.default')

@section("title")
    @lang("errors.Oops! Something wrong...")
@endsection

@section("content")
    <div id="error-page" class="d-flex flex-column align-items-center text-center px-2">
        <div class="d-flex py-5">
            <div class="container d-flex justify-content-center align-items-center">
                <div class="text-center">
                    <div class="error-image mx-auto">
                        <img src="{{asset('assets/imgs/ilustrations/chameleon.png')}}" alt="Hangout Chameleon"
                             width="100%" height="auto">
                    </div>
                    <h1 class="error-header fw-bold my-1"> {{$status}}: {{ $titleMessage }}</h1>
                    <h2 class="error-text mx-auto">
                        {{ $message }}
                    </h2>
                    <a href="{{ route('home') }}"
                       class="error-button btn btn-danger mb-3" aria-label="@lang('errors.Return to Homepage')"
                       title="@lang('errors.Return to Homepage')">@lang("errors.Back to the Party")</a>
                    <p class="error-side-text mx-auto">
                        @lang("errors.You’ve stumbled into the wrong jungle. But don't worry, the fun is just a click away!")
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection

