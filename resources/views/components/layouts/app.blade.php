@props([
    'title' => 'Ancient Paths, Modern Soul',
    'description' => 'KM Explore — Compare and explore the best travel destinations across South Korea and Myanmar.',
])
@php
    $themeCssPath = 'assets/css/theme.css';
    $themeCssVersion = file_exists(public_path($themeCssPath)) ? filemtime(public_path($themeCssPath)) : time();
    $homeCssPath = 'assets/css/home.css';
    $homeCssVersion = file_exists(public_path($homeCssPath)) ? filemtime(public_path($homeCssPath)) : time();
    $chatbotCssPath = 'assets/css/chatbot.css';
    $chatbotCssVersion = file_exists(public_path($chatbotCssPath)) ? filemtime(public_path($chatbotCssPath)) : time();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $description }}">
    <title>KM Explore | {{ $title }}</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Noto+Sans+KR:wght@400;600;700&family=Noto+Sans+Myanmar:wght@400;600;700&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    {{-- Icons --}}
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">

    {{-- Shared theme CSS --}}
    <link href="{{ asset($themeCssPath) }}?v={{ $themeCssVersion }}" rel="stylesheet">

    {{-- Base site CSS --}}
    <link href="{{ asset($homeCssPath) }}?v={{ $homeCssVersion }}" rel="stylesheet">

    {{-- Chatbot widget CSS --}}
    <link href="{{ asset($chatbotCssPath) }}?v={{ $chatbotCssVersion }}" rel="stylesheet">

    {{-- Per-page styles --}}
    @stack('styles')
</head>
<body>

    <x-navbar />

    <main>
        {{ $slot }}
    </main>

    <x-footer />

    <x-chatbot-widget />

    <x-toast />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    {{-- Shared site scripts --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Navbar scroll shadow
            const navbar = document.getElementById('navbar');
            if (navbar) {
                window.addEventListener('scroll', () => {
                    navbar.classList.toggle('scrolled', window.scrollY > 20);
                });
            }

            // Fade-up on scroll
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
            document.querySelectorAll('.sv-fade-up').forEach(el => observer.observe(el));

            // Smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        e.preventDefault();
                        const navbarHeight = navbar ? navbar.offsetHeight : 80;
                        const top = target.getBoundingClientRect().top + window.pageYOffset - 80;
                        window.scrollTo({ top: top - (navbarHeight - 80), behavior: 'smooth' });
                    }
                });
            });
        });
    </script>

    {{-- Per-page scripts --}}
    @stack('scripts')

</body>
</html>
