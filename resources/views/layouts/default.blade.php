<html lang="{{ app()->getLocale() }}" class="{{ $activeTheme ?? 'theme-default' }}">
<head>
    {{-- Global Head --}}
    @include('layouts.partials.head')
    @stack('additional-head')

    {{-- Title of app --}}
    <title>@yield('title', trans('header.Hangout - Card Game 🃏 🎲'))</title>

    @stack('styles') {{-- Dynamic CSS per page --}}
</head>

<body class="d-flex flex-column min-vh-100 preload @yield('body-class', 'default')">

{{-- Content --}}
<main class="d-flex flex-column justify-content-between flex-grow-1 min-vh-100">
    @unless(isset($hideHeader))
        @include('layouts.partials.header')
    @endunless

    <div class="h-100">
        @yield('content')
    </div>

    @unless(isset($hideFooter))
        @include('layouts.partials.footer')
    @endunless
</main>

{{-- Toasts --}}
@unless(isset($hasActiveModals))
    <div id="toasts">
        @include('components.toast')
    </div>
@endunless

{{-- Optional modals injected from views --}}
@unless(isset($hasActiveModals))
    <div id="modals">
        @stack('modals')
    </div>
@endunless

@include('components.modal.cookie')

{{-- Scripts applied on Full Page --}}
@include('layouts.partials.scripts')

@stack('scripts') {{-- Dynamic JS --}}
</body>
</html>
