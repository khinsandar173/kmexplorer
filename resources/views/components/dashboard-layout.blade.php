@props([
    'title' => 'Dashboard',
    'subtitle' => 'Travel operations overview',
    'active' => 'dashboard',
])
@php
    /** @var \App\Models\User|null $currentUser */
    $currentUser = auth()->user();
    $currentRole = $currentUser?->role?->value ?? 'user';
    $roleLabel = str($currentRole)->replace('_', ' ')->title();
    $themeCssPath = 'assets/css/theme.css';
    $themeCssVersion = file_exists(public_path($themeCssPath)) ? filemtime(public_path($themeCssPath)) : time();
    $cssPath = 'assets/css/admin/dashboard.css';
    $v = file_exists(public_path($cssPath)) ? filemtime(public_path($cssPath)) : time();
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
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@400;600;700&family=Noto+Sans+Myanmar:wght@400;600;700&family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
        <link href="{{ asset($themeCssPath) }}?v={{ $themeCssVersion }}" rel="stylesheet">
        <link href="{{ asset($cssPath) }}?v={{ $v }}" rel="stylesheet">
        <link href="{{ asset($chatbotCssPath) }}?v={{ $chatbotCssVersion }}" rel="stylesheet">
    </head>
    <body>
        <div id="app" class="dashboard-shell">
            <div id="sidebar-backdrop" class="dashboard-sidebar-backdrop" onclick="toggleSidebar(false)" hidden></div>
            {{-- Sidebar --}}
            <aside id="sidebar" class="dashboard-sidebar d-flex flex-column p-3 p-lg-4" aria-label="Dashboard menu">
                <div class="d-flex align-items-center gap-3 mb-3 pb-3 flex-shrink-0" style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                    <a href="{{ route('welcome') }}" class="d-flex align-items-center gap-3 text-decoration-none text-white flex-grow-1" style="min-width:0;">
                        <span class="brand-mark">KM</span>
                        <div class="flex-grow-1" style="min-width:0;">
                            <div class="brand-title text-white">KM Explore</div>
                            <span class="role-badge">{{ $roleLabel }}</span>
                        </div>
                    </a>
                    <button type="button" class="dashboard-sidebar-close d-lg-none" onclick="toggleSidebar(false)" aria-label="Close menu">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <nav class="dashboard-sidebar__nav flex-grow-1">
                    <div class="nav-section-label mb-2">{{ __('messages.dashboard') }}</div>
                    <a class="dashboard-nav-link {{ $active === 'dashboard' ? 'is-active' : '' }}" href="{{ route($currentRole === 'admin' ? 'admin.dashboard' : 'user.dashboard') }}">
                        <i class="bi bi-grid"></i>
                        <span>{{ __('messages.dashboard') }}</span>
                    </a>
                    <a class="dashboard-nav-link {{ $active === 'profile' ? 'is-active' : '' }}" href="{{ route('profile.edit') }}">
                        <i class="bi bi-person-circle"></i>
                        <span>{{ __('messages.profile_management') }}</span>
                    </a>

                    <div class="nav-section-label mt-4 mb-2">{{ $currentRole === 'admin' ? __('messages.catalog') : __('messages.explore') }}</div>
                    @if ($currentRole === 'admin')
                        <a class="dashboard-nav-link {{ $active === 'places' ? 'is-active' : '' }}" href="{{ route('admin.places.index') }}">
                            <i class="bi bi-geo-alt"></i>
                            <span>{{ __('messages.destinations') }}</span>
                        </a>
                        <a class="dashboard-nav-link {{ $active === 'cities' ? 'is-active' : '' }}" href="{{ route('admin.cities.index') }}">
                            <i class="bi bi-building"></i>
                            <span>{{ __('messages.cities') }}</span>
                        </a>
                        <a class="dashboard-nav-link {{ $active === 'categories' ? 'is-active' : '' }}" href="{{ route('admin.categories.index') }}">
                            <i class="bi bi-tags"></i>
                            <span>{{ __('messages.categories') }}</span>
                        </a>
                        <a class="dashboard-nav-link {{ $active === 'comparisons' ? 'is-active' : '' }}" href="{{ route('admin.comparisons.index') }}">
                            <i class="bi bi-shuffle"></i>
                            <span>{{ __('messages.comparison') }}</span>
                        </a>
                        <a class="dashboard-nav-link {{ $active === 'tours' ? 'is-active' : '' }}" href="{{ route('admin.tours.index') }}">
                            <i class="bi bi-map"></i>
                            <span>{{ __('messages.tour_packages') }}</span>
                        </a>
                    @else
                        <a class="dashboard-nav-link {{ $active === 'places' ? 'is-active' : '' }}" href="{{ route('places.index') }}">
                            <i class="bi bi-geo-alt"></i>
                            <span>{{ __('messages.destinations') }}</span>
                        </a>
                        <a class="dashboard-nav-link {{ $active === 'compare' ? 'is-active' : '' }}" href="{{ route('compare.index') }}">
                            <i class="bi bi-shuffle"></i>
                            <span>{{ __('messages.nav_comparison') }}</span>
                        </a>
                        <a class="dashboard-nav-link {{ $active === 'tours' ? 'is-active' : '' }}" href="{{ route('tours.index') }}">
                            <i class="bi bi-map"></i>
                            <span>{{ __('messages.tour_packages') }}</span>
                        </a>
                        <a class="dashboard-nav-link {{ $active === 'bookings' ? 'is-active' : '' }}" href="{{ route('bookings.index') }}">
                            <i class="bi bi-calendar-check"></i>
                            <span>{{ __('messages.my_bookings') }}</span>
                        </a>
                        <a class="dashboard-nav-link {{ $active === 'contact' ? 'is-active' : '' }}" href="{{ route('contact.create') }}">
                            <i class="bi bi-envelope"></i>
                            <span>{{ __('messages.contact') }}</span>
                        </a>
                    @endif

                    @if ($currentRole === 'admin')
                        <div class="nav-section-label mt-4 mb-2">{{ __('messages.management') }}</div>
                        <a class="dashboard-nav-link {{ $active === 'users' ? 'is-active' : '' }}" href="{{ route('admin.users') }}">
                            <i class="bi bi-people"></i>
                            <span>{{ __('messages.users') }}</span>
                        </a>
                        <a class="dashboard-nav-link {{ $active === 'contact-messages' ? 'is-active' : '' }}" href="{{ route('admin.contact-messages.index') }}">
                            <i class="bi bi-envelope-paper"></i>
                            <span>{{ __('messages.contact_messages') }}</span>
                        </a>
                        <a class="dashboard-nav-link {{ $active === 'bookings' ? 'is-active' : '' }}" href="{{ route('admin.bookings.index') }}">
                            <i class="bi bi-calendar-check"></i>
                            <span>{{ __('messages.bookings') }}</span>
                        </a>
                        <a class="dashboard-nav-link {{ $active === 'reviews' ? 'is-active' : '' }}" href="{{ route('admin.reviews.index') }}">
                            <i class="bi bi-star"></i>
                            <span>{{ __('messages.reviews') }}</span>
                        </a>
                        <a class="dashboard-nav-link {{ $active === 'ai-settings' ? 'is-active' : '' }}" href="{{ route('admin.ai-settings.index') }}">
                            <i class="bi bi-robot"></i>
                            <span>{{ __('messages.ai_settings') }}</span>
                        </a>
                    @endif
                </nav>

                <div class="mt-auto pt-3 flex-shrink-0" style="border-top: 1px solid rgba(255,255,255,0.1);">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white fw-bold" style="width:36px;height:36px;font-size:0.8rem;">
                            {{ strtoupper(substr($currentUser?->name ?? 'G', 0, 2)) }}
                        </div>
                        <div class="flex-grow-1" style="min-width:0;">
                            <div class="fw-semibold text-white small text-truncate">{{ $currentUser?->name ?? 'Guest' }}</div>
                            <div class="text-white-50" style="font-size:0.7rem;">{{ $roleLabel }}</div>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <button class="btn btn-outline-light btn-sm w-100 py-2" type="submit">
                            <i class="bi bi-box-arrow-right me-2"></i>{{ __('messages.logout') }}
                        </button>
                    </form>
                </div>
            </aside>

            {{-- Main Content --}}
            <div class="flex-grow-1 dashboard-main">
                <nav class="navbar dashboard-topbar px-3 px-md-4 py-2 mb-4 sticky-top">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <button type="button" class="dashboard-menu-toggle d-lg-none" onclick="toggleSidebar(true)" aria-label="Open menu">
                            <i class="bi bi-list"></i>
                        </button>
                        <span class="dashboard-topbar__title">{{ $title }}</span>
                    </div>
                    
                    <div class="d-flex align-items-center gap-2 gap-md-3">
                        <div class="dropdown">
                            <button
                                class="btn btn-sm btn-light border dropdown-toggle d-inline-flex align-items-center gap-2"
                                type="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                            >
                                <i class="bi bi-globe2"></i>
                                <span>
                                    @switch(app()->getLocale())
                                        @case('ko')
                                            KO
                                            @break
                                        @case('my')
                                            MY
                                            @break
                                        @default
                                            EN
                                    @endswitch
                                </span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <li>
                                    <a class="dropdown-item" href="{{ route('language.switch', 'en') }}">{{ __('messages.english') }}</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('language.switch', 'ko') }}">{{ __('messages.korean') }}</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('language.switch', 'my') }}">{{ __('messages.myanmar') }}</a>
                                </li>
                            </ul>
                        </div>
                        <div class="d-none d-md-flex align-items-center gap-2">
                            <span class="text-muted small">{{ __('messages.welcome') }},</span>
                            <span class="fw-semibold small" style="color: var(--color-primary);">{{ $currentUser?->name }}</span>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="rounded-circle bg-light border d-flex align-items-center justify-content-center text-decoration-none" style="width:32px;height:32px;" title="{{ __('messages.profile_management') }}">
                            <i class="bi bi-person" style="color: var(--color-primary);"></i>
                        </a>
                    </div>
                </nav>

                <div class="px-3 px-md-4 pb-4">
                    <x-toast />
                    {{ $slot }}
                </div>
            </div>
        </div>

        <x-chatbot-widget />

        <script>
            function toggleSidebar(forceOpen) {
                const sidebar = document.getElementById('sidebar');
                const backdrop = document.getElementById('sidebar-backdrop');
                const shouldOpen = typeof forceOpen === 'boolean'
                    ? forceOpen
                    : ! sidebar.classList.contains('show');

                sidebar.classList.toggle('show', shouldOpen);
                backdrop.classList.toggle('is-visible', shouldOpen);
                backdrop.hidden = ! shouldOpen;
                document.body.classList.toggle('dashboard-sidebar-open', shouldOpen);
            }
        </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        @stack('scripts')
    </body>
</html>
