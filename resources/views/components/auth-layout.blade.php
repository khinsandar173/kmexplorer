@props([
    'title' => 'KM Explore',
])
@php
    $themeCssPath = 'assets/css/theme.css';
    $themeCssVersion = file_exists(public_path($themeCssPath)) ? filemtime(public_path($themeCssPath)) : time();
    $loginCssPath = 'assets/css/login.css';
    $loginCssVersion = file_exists(public_path($loginCssPath)) ? filemtime(public_path($loginCssPath)) : time();
    $chatbotCssPath = 'assets/css/chatbot.css';
    $chatbotCssVersion = file_exists(public_path($chatbotCssPath)) ? filemtime(public_path($chatbotCssPath)) : time();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>KM Explore | {{ $title }}</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@400;600;700&family=Noto+Sans+Myanmar:wght@400;600;700&family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
        <link href="{{ asset($themeCssPath) }}?v={{ $themeCssVersion }}" rel="stylesheet">
        <link href="{{ asset($loginCssPath) }}?v={{ $loginCssVersion }}" rel="stylesheet">
        <link href="{{ asset($chatbotCssPath) }}?v={{ $chatbotCssVersion }}" rel="stylesheet">
    </head>
    <body>
        <div class="site-shell">
            <header class="site-header">
                <nav class="site-header__inner" aria-label="Primary">
                    <a class="site-brand" href="{{ route('welcome') }}">KM Explore</a>
                    <div class="site-header__links">
                        <a class="site-link {{ request()->routeIs('login') ? 'is-active' : '' }}" href="{{ route('login') }}">{{ __('messages.login') }}</a>
                        <a class="site-link {{ request()->routeIs('register') ? 'is-active' : '' }}" href="{{ route('register') }}">{{ __('messages.register') }}</a>
                    </div>
                </nav>
            </header>

            <main class="site-main">
                {{ $slot }}
            </main>

            <footer class="site-footer">
                <p class="site-footer__note">&copy; {{ date('Y') }} KM Explore</p>
            </footer>
        </div>

        <x-toast />
        <x-chatbot-widget />
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    </body>
</html>
