<section id="reading-sucks">
    <div class="container">
        <div class="d-xl-flex justify-content-between">
            <div>
                <div class="reading-sucks-text-container">
                    <div class="d-flex flex-column mb-4">
                        <p class="main-page-upper-header">@lang("home.Reading")</p>
                        <div>
                            <p class="main-page-lower-header d-inline-block">@lang("home.SUCKS")</p>
                        </div>
                    </div>
                    <p class="text-paragraph-special">
                        @lang('home.READING_DESCRIPTION')
                    </p>
                </div>

                <div>
                    <div class="hanging-rope">
                        <img src="{{asset('assets/imgs/ilustrations/spy-rope.png')}}" alt="Hangout rope">
                    </div>

                    <div class="hanging-rope-2">
                        <img src="{{asset('assets/imgs/ilustrations/spy-rope.png')}}" alt="Hangout rope">
                    </div>


                    <div class="hanging-cat">
                        <img src="{{asset('assets/imgs/ilustrations/spy.png')}}" alt="Hangout cat">
                    </div>
                </div>
            </div>

            <div class="video-block position-relative mt-5">
                <video controls preload="none"  controlsList="nodownload" oncontextmenu="return false;"
                       poster="{{asset('assets/imgs/Video-preview.png')}}">
                    <source data-src="{{ asset('video/how to play.mp4') }}" type="video/mp4"></source>
                    <p class="vjs-no-js">
                        To view this video please enable JavaScript, and consider upgrading to a
                        web browser that
                        <a href="https://videojs.com/html5-video-support/" target="_blank">
                            supports HTML5 video
                        </a>
                    </p>
                </video>
                <span class="video-overlay text-white top-50 start-50 position-absolute fw-semibold translate-middle">
                    @lang("home.Video")
                </span>
            </div>
        </div>
    </div>

    <div>
        <div class="d-flex justify-content-between align-items-center justify-content-lg-end px-5" style="margin-top: 70px">
            <div class="reading-kangaroo-image">
                <img src="{{asset('assets/imgs/ilustrations/pickup-lines.png')}}" alt="Reading kangaroo">
            </div>
            <div class="reading-container text-end">
                <p class="main-page-upper-header text-end">@lang("home.If you want")</p>
                <p class="main-page-lower-header d-inline-block">@lang("home.TO READ")</p>
                <p class="text-paragraph-special mt-2 text-end">
                    @lang("home.We got you. Here is the link to our PDF Rulebook:")
                </p>

                <x-common.link
                    :href="url('/rules')"
                    class="rule-btn d-none d-sm-block btn btn-outline-light d-flex align-items-center justify-content-center mt-1 mt-sm-0"
                    :title="__('home.Open Rulebook')"
                    :customAttributes="[
                    'aria-label' => __('home.Open Rulebook'),
                ]">
                    @lang("home.RULEBOOK")
                    @include('components.icons.arrow-right')
                </x-common.link>
            </div>
        </div>
    </div>
</section>
