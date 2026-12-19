<nav class="km-navbar-shell fixed-top" id="navbar">
    <div class="container-xxl px-3 px-lg-4">
        <nav class="navbar navbar-expand-xl navbar-light km-navbar" aria-label="Primary navigation">
            <div class="container-fluid px-0">
                <a class="navbar-brand km-navbar-brand" href="{{ route('welcome') }}">
                    <span class="km-navbar-brand__mark">KM</span>
                    <span class="km-navbar-brand__text">Explore</span>
                </a>

                <button
                    class="navbar-toggler km-navbar-toggler border-0 shadow-none"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#kmMainNavbar"
                    aria-controls="kmMainNavbar"
                    aria-expanded="false"
                    aria-label="Toggle navigation"
                >
                    <span class="km-navbar-toggler__line"></span>
                    <span class="km-navbar-toggler__line"></span>
                    <span class="km-navbar-toggler__line"></span>
                </button>

                <div class="collapse navbar-collapse" id="kmMainNavbar">
                    <ul class="navbar-nav mx-auto align-items-xl-center gap-xl-2 mb-4 mb-xl-0">
                        <li class="nav-item">
                            <a class="nav-link km-nav-link {{ request()->routeIs('welcome') ? 'active' : '' }}" href="{{ route('welcome') }}">
                                {{ __('messages.nav_home') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link km-nav-link {{ request()->routeIs('places.*') ? 'active' : '' }}" href="{{ route('places.index') }}">
                                {{ __('messages.nav_destinations') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link km-nav-link {{ request()->routeIs('compare.*') ? 'active' : '' }}" href="{{ route('compare.index') }}">
                                {{ __('messages.nav_comparison') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link km-nav-link {{ request()->routeIs('tours.*') ? 'active' : '' }}" href="{{ route('tours.index') }}">
                                {{ __('messages.nav_experiences') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link km-nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                                {{ __('messages.nav_about') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link km-nav-link {{ request()->routeIs('contact.*') ? 'active' : '' }}" href="{{ route('contact.create') }}">
                                {{ __('messages.nav_contact') }}
                            </a>
                        </li>
                    </ul>

                    <div class="d-flex flex-column flex-xl-row align-items-stretch align-items-xl-center gap-3 gap-xl-2 ms-xl-4">
                        <div class="dropdown">
                            <button
                                class="btn km-lang-toggle dropdown-toggle w-100"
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

                            <ul class="dropdown-menu dropdown-menu-end km-lang-menu">
                                <li>
                                    <a class="dropdown-item km-lang-item" href="{{ route('language.switch', 'en') }}">
                                        <span>English</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item km-lang-item" href="{{ route('language.switch', 'ko') }}">
                                        <span>한국어</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item km-lang-item" href="{{ route('language.switch', 'my') }}">
                                        <span>မြန်မာ</span>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        @auth
                            <a
                                href="{{ auth()->user()->role?->value === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}"
                                class="btn km-nav-cta"
                            >
                                <i class="bi bi-person-circle"></i>
                                {{ __('messages.dashboard') }}
                            </a>
                        @else
                            <div class="d-flex flex-column flex-sm-row gap-2 w-100 w-xl-auto">
                                <a href="{{ route('login') }}" class="btn km-nav-btn km-nav-btn--ghost">{{ __('messages.nav_login') }}</a>
                                <a href="{{ route('register') }}" class="btn km-nav-cta">{{ __('messages.nav_get_started') }}</a>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
    </div>
</nav>
