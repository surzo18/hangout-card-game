{{-- Set character encoding to UTF-8 --}}
<meta charset="UTF-8">

{{-- Set viewport settings for responsive design --}}
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, minimum-scale=1.0, user-scalable=yes">

{{-- Set compatibility mode for IE --}}
<meta http-equiv="X-UA-Compatible" content="ie=edge">

{{-- Define various favicon sizes for different devices and browsers --}}
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
<link rel="icon" type="image/png" href="{{ asset('favicon-32x32.png') }}" sizes="32x32">
<link rel="icon" type="image/png" href="{{ asset('favicon-16x16.png') }}" sizes="16x16">
<link rel="apple-touch-icon" sizes="152x152" href="{{ asset('apple-touch-icon.png') }}">
<link rel="manifest" href="{{ asset('site.webmanifest') }}">
<link rel="icon" type="image/png" sizes="192x192" href="{{ asset('android-chrome-192x192.png') }}">
<link rel="icon" type="image/png" sizes="512x512" href="{{ asset('android-chrome-512x512.png') }}">

{{-- Meta tags for SEO --}}
<meta name="description" content="@yield('meta_description', __('meta.description'))">
<meta name="keywords" content="@yield('meta_keywords', __('meta.keywords'))">

{{-- Open Graph meta tags for social media sharing --}}
<meta property="og:title" content="@yield('og_title', __('meta.og_title'))">
<meta property="og:description" content="@yield('og_description', __('meta.og_description'))">
<meta property="og:image" content="@yield('og_image', __('meta.og_image'))">
<meta property="og:url" content="@yield('og_url', __('meta.og_url'))">

{{-- Twitter card meta tag --}}
<meta name="twitter:card" content="summary_large_image">

{{-- Load Font Awesome for icons --}}
{{-- <script defer src="https://kit.fontawesome.com/{{ config('app.font_awesome_key') }}.js" crossorigin="anonymous"></script> --}}

{{-- Preload CSS file for better performance --}}
<link rel="stylesheet" href="{{ mix('css/app.css') }}">

{{-- Fallback for browsers that do not support preloading --}}
<noscript>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
</noscript>

{{-- Preconnect to Google Fonts for faster font loading --}}
<link rel="preconnect" href="https://fonts.gstatic.com">

{{-- Preload Google Fonts --}}
<link rel="preload" href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
<link rel="preload" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">

{{-- Custom Global Variables to JS --}}
<script>
    window.Laravel = {
        csrfToken: '{{ csrf_token() }}',
        locale: '{{ app()->getLocale() }}'
    };
</script>

{{-- Fallback for fonts if JavaScript is disabled --}}
<noscript>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</noscript>

{{-- Load Google Tag Manager script after window load with delay --}}
@env('production')
    {{-- Preconnect to Google Tag Manager for faster loading --}}
    <link rel="preconnect" href="https://www.googletagmanager.com">

    <script>
        window.addEventListener('load', function () {
            setTimeout(function () {
                let gtmScript = document.createElement('script');
                gtmScript.src = 'https://www.googletagmanager.com/gtag/js?id={{ config('services.gtm_id') }}';
                gtmScript.async = true;
                gtmScript.defer = true;
                document.body.appendChild(gtmScript);

                gtmScript.onload = function () {
                    window.dataLayer = window.dataLayer || [];

                    function gtag() {
                        dataLayer.push(arguments);
                    }

                    gtag('js', new Date());
                    gtag('config', '{{ config('services.gtm_id') }}');
                };
            }, 3000);
        });
    </script>
@endenv

