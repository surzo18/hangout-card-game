<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <style>
        .email-container {
            font-family: Arial, sans-serif;
            background-color: #000;
            color: #ffffff !important;
            width: 100%;
            max-width: 450px;
            margin: 0 auto;
            padding: 20px;
            border: 2px solid #6f42c1;
            border-radius: 12px;
            box-sizing: border-box;
        }

        .email-header {
            text-align: center;
            padding: 10px 0 0;
        }

        .email-logo {
            margin: 0 auto 20px;
            max-width: 220px;
        }

        .email-logo img {
            width: 100%;
        }

        .visually-hidden {
            visibility: hidden;
        }

        .text-center {
            text-align: center;
        }

        .fw-bold {
            font-weight: 900;
        }

        .mb-0 {
            margin-bottom: 0;
        }

        .email-content {
            margin: 0;
        }

        .email-content h1 {
            font-size: 1.5rem;
            margin-top: 0;
            margin-bottom: 40px;
            text-align: center;
        }

        .email-content p {
            color: white !important;
            line-height: 1.6;
        }

        .email-content .message {
            max-width: 400px;
            margin: 0 auto;
            color: white !important;
        }

        .email-footer {
            text-align: center;
            padding: 10px 0;
            font-size: 12px;
            color: #777777;
        }

        .email-footer .email-button {
            display: inline-block;
            padding: 15px 20px;
            margin: 20px auto;
            background-color: #6f42c1;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 5px;
            letter-spacing: .1rem;
            text-transform: uppercase;
        }

        .email-footer .email-button:hover {
            background-color: #612fbb;
        }
    </style>
</head>
<body>
<div class="email-container">
    <div class="email-header">
        <div class="email-logo">
            <a href="{{ route('home') }}" title="@lang('emails.back_to_home')" aria-label="@lang('emails.back_to_home')">
                <div class="email-logo">
                    <img src="{{ asset('assets/imgs/logo-horizontal-for-email.png') }}" alt="Hangout Logo">
                </div>
            </a>
        </div>
    </div>
    <div class="email-content">
        @yield('content')
    </div>
    <div class="email-footer">
        <a href="https://example.com" class="email-button">@lang('emails.visit_website')</a>
        <p>
            &copy; {{ date('Y') }} Hangout s.r.o. All rights reserved.
        </p>
    </div>
</div>
</body>
</html>
