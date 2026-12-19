@php
    $placesCssPath = 'assets/css/places.css';
    $placesCssVersion = file_exists(public_path($placesCssPath)) ? filemtime(public_path($placesCssPath)) : time();
    $reviewsCssPath = 'assets/css/reviews.css';
    $reviewsCssVersion = file_exists(public_path($reviewsCssPath)) ? filemtime(public_path($reviewsCssPath)) : time();
@endphp

<x-layouts.app :title="__('pages.places.meta_title')" :description="__('pages.places.meta_description')">
    @push('styles')
        <link href="{{ asset($placesCssPath) }}?v={{ $placesCssVersion }}" rel="stylesheet">
        <link href="{{ asset($reviewsCssPath) }}?v={{ $reviewsCssVersion }}" rel="stylesheet">
    @endpush

    <div class="places-page">
        <x-page-mv
            :kicker="__('pages.places.kicker')"
            :title="__('pages.places.title')"
            :text="__('pages.places.text')"
            :image="$heroPlace?->heroUrl()"
            :image-alt="$heroPlace?->place_name ?? __('pages.places.image_alt')"
        >
            <x-slot:crumb>
                <nav class="page-mv__crumb" aria-label="Breadcrumb">
                    <a href="{{ route('welcome') }}">{{ __('pages.common.home') }}</a>
                    <span>/</span>
                    <span>{{ __('pages.common.destinations') }}</span>
                </nav>
            </x-slot:crumb>
            <div class="page-mv__meta">
                <span class="page-mv__pill"><strong>{{ $places->total() }}</strong> {{ __('pages.places.matched') }}</span>
                <span class="page-mv__pill"><strong>{{ $countries ? count($countries) : 2 }}</strong> {{ __('pages.places.countries') }}</span>
                <span class="page-mv__pill"><strong>{{ $cities->count() }}</strong> {{ __('pages.places.cities_in_filter') }}</span>
            </div>
        </x-page-mv>

        <div class="container-site">
            <form class="places-filter" method="get" action="{{ route('places.index') }}">
                <div class="places-filter__grid">
                    <div class="places-filter__field">
                        <label for="q" class="places-filter__label">{{ __('pages.places.search_label') }}</label>
                        <input type="search" id="q" name="q" class="places-filter__input"
                               value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('pages.places.search_placeholder') }}">
                    </div>
                    <div class="places-filter__field">
                        <label for="country" class="places-filter__label">{{ __('pages.common.country') }}</label>
                        <select id="country" name="country" class="places-filter__select">
                            <option value="">{{ __('pages.common.all_countries') }}</option>
                            @foreach ($countries as $countryOption)
                                <option value="{{ $countryOption->value }}" @selected(($filters['country'] ?? '') === $countryOption->value)>
                                    {{ $countryOption->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="places-filter__field">
                        <label for="city_id" class="places-filter__label">{{ __('pages.common.city') }}</label>
                        <select id="city_id" name="city_id" class="places-filter__select">
                            <option value="">{{ __('pages.common.all_cities') }}</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->id }}"
                                        data-country="{{ $city->country->value }}"
                                        @selected(($filters['city_id'] ?? '') == $city->id)>
                                    {{ $city->city_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="places-filter__field">
                        <span class="places-filter__label" aria-hidden="true">&nbsp;</span>
                        <button type="submit" class="sv-btn sv-btn--gold places-filter__submit">
                            <i class="bi bi-search me-1"></i>{{ __('pages.common.search') }}
                        </button>
                    </div>
                </div>
            </form>

            @if ($comparisonSource)
                <div class="places-compare-session">
                    <div class="places-compare-session__content">
                        <span class="places-compare-session__kicker">{{ __('pages.places.compare_kicker') }}</span>
                        <h2 class="places-compare-session__title">{{ __('pages.places.compare_ready', ['name' => $comparisonSource->place_name]) }}</h2>
                        <p class="places-compare-session__text">
                            {{ __('pages.places.compare_pick') }}
                        </p>
                    </div>
                    <div class="places-compare-session__meta">
                        <span class="places-compare-session__pill"><i class="bi bi-flag"></i>{{ $comparisonSource->country->label() }}</span>
                        <span class="places-compare-session__pill"><i class="bi bi-geo-alt"></i>{{ $comparisonSource->city?->city_name ?? __('pages.places.unknown_city') }}</span>
                    </div>
                </div>
            @endif

            @if ($places->count())
                <div class="places-grid">
                    @foreach ($places as $place)
                        @php
                            $currencyLabel = $place->country === \App\Enums\Country::MYANMAR ? __('pages.places.currency_value') : __('pages.places.currency_premium');
                            $countryToneClass = $place->country === \App\Enums\Country::KOREA ? 'places-card__badge--korea' : '';
                            $thumbnail = $place->heroUrl();
                            $galleryCount = $place->images_count ?? null;
                        @endphp
                        <article class="places-card sv-fade-up">
                            <a href="{{ route('places.show', $place) }}" class="places-card__media-link text-decoration-none text-reset">
                                <div class="places-card__image">
                                    @if ($thumbnail)
                                        <img src="{{ $thumbnail }}" alt="{{ $place->place_name }}" loading="lazy">
                                    @endif
                                    <span class="places-card__badge {{ $countryToneClass }}">
                                        {{ $place->country->label() }}
                                    </span>
                                </div>
                            </a>
                            <div class="places-card__body">
                                <div class="places-card__header">
                                    <div>
                                        <h2 class="places-card__title">{{ $place->place_name }}</h2>
                                        <p class="places-card__meta">
                                            <i class="bi bi-geo-alt me-1"></i>{{ $place->city?->city_name ?? __('pages.places.unknown_city') }}
                                        </p>
                                    </div>
                                    <span class="places-card__mini-pill">
                                        <i class="bi bi-cash-coin"></i>{{ $currencyLabel }}
                                    </span>
                                </div>

                                {{-- CSS clamps these to a fixed number of lines so cards stay aligned. --}}
                                <p class="places-card__text">{{ $place->description }}</p>

                                @if ($place->featured_food)
                                    <div class="places-card__signature-spotlight">
                                        <span class="places-card__signature-icon" aria-hidden="true">
                                            <i class="bi bi-award-fill"></i>
                                        </span>
                                        <div class="places-card__signature-body">
                                            <span class="places-card__signature-kicker">{{ __('pages.places.signature_dish') }}</span>
                                            <strong class="places-card__signature-title">{{ $place->featured_food }}</strong>
                                        </div>
                                    </div>
                                @endif

                                <div class="places-card__feature-grid">
                                    <div class="places-card__feature">
                                        <span class="places-card__feature-label">{{ __('pages.places.weather') }}</span>
                                        <span class="places-card__feature-value">{{ $place->weather_info ?: __('pages.places.weather_fallback') }}</span>
                                    </div>
                                    <div class="places-card__feature">
                                        <span class="places-card__feature-label">{{ __('pages.places.cuisine') }}</span>
                                        <span class="places-card__feature-value">{{ $place->food_info ?: __('pages.places.cuisine_fallback') }}</span>
                                    </div>
                                    <div class="places-card__feature">
                                        <span class="places-card__feature-label">{{ __('pages.places.culture') }}</span>
                                        <span class="places-card__feature-value">{{ $place->culture_info ?: __('pages.places.culture_fallback') }}</span>
                                    </div>
                                </div>

                                <div class="places-card__info-chips">
                                    @if ($place->reviewsCount() > 0 && $place->averageRating() !== null)
                                        <span class="places-card__chip places-card__chip--rating"><i class="bi bi-star-fill"></i>{{ __('pages.reviews.hero_badge', ['avg' => number_format($place->averageRating(), 1), 'count' => $place->reviewsCount()]) }}</span>
                                    @endif
                                    @if ($place->featured_food)
                                        <span class="places-card__chip places-card__chip--signature"><i class="bi bi-award"></i>{{ $place->featured_food }}</span>
                                    @endif
                                    @if ($place->city?->has_airport)
                                        <span class="places-card__chip"><i class="bi bi-airplane"></i>{{ __('pages.places.airport') }}</span>
                                    @endif
                                    <span class="places-card__chip"><i class="bi bi-palette"></i>{{ __('pages.places.cultural_notes') }}</span>
                                    <span class="places-card__chip"><i class="bi bi-cloud-sun"></i>{{ __('pages.places.weather_chip') }}</span>
                                    <span class="places-card__chip"><i class="bi bi-images"></i>{{ $galleryCount ? __('pages.places.assets', ['count' => $galleryCount]) : __('pages.places.assets_multi') }}</span>
                                </div>

                                <div class="places-card__actions">
                                    <a href="{{ route('places.show', $place) }}" class="sv-btn sv-btn--ghost places-card__action-link">
                                        {{ __('pages.common.view_details') }} <i class="bi bi-arrow-right"></i>
                                    </a>
                                    <form action="{{ route('compare.add', $place) }}" method="POST" class="places-card__compare-form js-compare-form">
                                        @csrf
                                        <button type="submit" class="sv-btn sv-btn--gold places-card__action-compare js-compare-button">
                                            <i class="bi bi-shuffle"></i>{{ __('pages.places.add_compare') }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($places->hasPages())
                    <div class="places-pagination">
                        {{ $places->links() }}
                    </div>
                @endif
            @else
                <div class="places-empty">
                    <i class="bi bi-compass display-4 d-block mb-3"></i>
                    <p class="mb-0">{{ __('pages.places.empty') }}</p>
                </div>
            @endif
        </div>
    </div>

    @php
        $compareCopy = [
            'kicker' => __('pages.places.compare_kicker'),
            'ready' => __('pages.places.compare_ready', ['name' => '__NAME__']),
            'pick' => __('pages.places.compare_pick'),
            'processing' => __('pages.places.processing'),
            'error' => __('pages.compare.compare_error'),
        ];
    @endphp
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const copy = @json($compareCopy);
            const countrySelect = document.getElementById('country');
            const citySelect = document.getElementById('city_id');
            const compareForms = document.querySelectorAll('.js-compare-form');
            const compareSessionAnchor = document.querySelector('.places-filter');

            function filterCities() {
                const country = countrySelect.value;

                Array.from(citySelect.options).forEach(option => {
                    if (!option.value) return;
                    const matches = !country || option.dataset.country === country;
                    option.hidden = !matches;
                    option.disabled = !matches;
                });

                const visibleSelected = Array.from(citySelect.options).find(
                    option => option.value === citySelect.value && !option.hidden
                );

                if (!visibleSelected) {
                    citySelect.value = '';
                }
            }

            countrySelect.addEventListener('change', filterCities);
            filterCities();

            function showCompareToast(message, type) {
                if (!message) {
                    return;
                }

                let container = document.querySelector('.toast-container');
                if (!container) {
                    container = document.createElement('div');
                    container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
                    container.style.zIndex = '9999';
                    document.body.appendChild(container);
                }

                const safeText = String(message).replace(/[&<>"']/g, function (char) {
                    return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[char];
                });
                const toneClass = type === 'error' ? 'bg-danger' : 'bg-success';
                const iconClass = type === 'error' ? 'bi-exclamation-triangle-fill' : 'bi-check-circle-fill';
                const toastElement = document.createElement('div');
                toastElement.className = 'toast align-items-center text-white border-0 shadow-lg ' + toneClass;
                toastElement.setAttribute('role', 'alert');
                toastElement.setAttribute('aria-live', 'assertive');
                toastElement.setAttribute('aria-atomic', 'true');
                toastElement.innerHTML = `
                    <div class="d-flex">
                        <div class="toast-body d-flex align-items-center gap-2">
                            <i class="bi ${iconClass} h5 mb-0"></i>
                            <div>${safeText}</div>
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                `;

                container.appendChild(toastElement);
                const toast = new bootstrap.Toast(toastElement, {
                    autohide: true,
                    delay: 4000
                });
                toastElement.addEventListener('hidden.bs.toast', function () {
                    toastElement.remove();
                });
                toast.show();
            }

            function renderCompareBanner(sourcePlace) {
                if (!compareSessionAnchor || !sourcePlace) {
                    return;
                }

                let banner = document.querySelector('.places-compare-session');

                if (!banner) {
                    banner = document.createElement('div');
                    banner.className = 'places-compare-session';
                    compareSessionAnchor.insertAdjacentElement('afterend', banner);
                }

                const safe = function (value) {
                    return String(value ?? '').replace(/[&<>"']/g, function (char) {
                        return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[char];
                    });
                };
                banner.innerHTML = `
                    <div class="places-compare-session__content">
                        <span class="places-compare-session__kicker">${safe(copy.kicker)}</span>
                        <h2 class="places-compare-session__title">${safe(copy.ready.replace('__NAME__', sourcePlace.name))}</h2>
                        <p class="places-compare-session__text">
                            ${safe(copy.pick)}
                        </p>
                    </div>
                    <div class="places-compare-session__meta">
                        <span class="places-compare-session__pill"><i class="bi bi-flag"></i>${safe(sourcePlace.country_label)}</span>
                        <span class="places-compare-session__pill"><i class="bi bi-geo-alt"></i>${safe(sourcePlace.city_name)}</span>
                    </div>
                `;
            }

            function compareToken(form) {
                const input = form.querySelector('input[name="_token"]');
                if (input && input.value) {
                    return input.value;
                }

                const meta = document.querySelector('meta[name="csrf-token"]');
                return meta ? (meta.getAttribute('content') || '') : '';
            }

            function compareTarget(form) {
                const action = new URL(form.action, window.location.href);
                return action.pathname + action.search;
            }

            function xsrfCookie() {
                const parts = document.cookie ? document.cookie.split('; ') : [];
                const row = parts.find(function (part) {
                    return part.indexOf('XSRF-TOKEN=') === 0;
                });
                return row ? decodeURIComponent(row.substring('XSRF-TOKEN='.length)) : '';
            }

            function postCompare(form, token, useCookie) {
                const headers = {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                };
                let body;

                if (useCookie) {
                    headers['X-XSRF-TOKEN'] = xsrfCookie();
                } else {
                    headers['X-CSRF-TOKEN'] = token;
                    headers['Content-Type'] = 'application/x-www-form-urlencoded;charset=UTF-8';
                    body = new URLSearchParams();
                    body.set('_token', token);
                }

                return fetch(compareTarget(form), {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: headers,
                    body: body,
                }).then(function (response) {
                    return response.text().then(function (text) {
                        let data = {};
                        try {
                            data = text ? JSON.parse(text) : {};
                        } catch (e) {
                            data = {};
                        }

                        return {
                            ok: response.ok,
                            status: response.status,
                            data: data,
                        };
                    });
                });
            }

            compareForms.forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    event.preventDefault();

                    const button = form.querySelector('.js-compare-button');
                    if (!button || button.disabled) {
                        return;
                    }

                    const originalHtml = button.innerHTML;
                    button.disabled = true;
                    button.innerHTML = '<i class="bi bi-hourglass-split"></i>' + copy.processing;

                    const token = compareToken(form);
                    let leaving = false;

                    postCompare(form, token, false)
                        .then(function (result) {
                            if (result.status !== 419) {
                                return result;
                            }

                            return postCompare(form, token, true);
                        })
                        .then(function (result) {
                            if (result.status !== 419) {
                                return result;
                            }

                            leaving = true;
                            HTMLFormElement.prototype.submit.call(form);
                            return null;
                        })
                        .then(function (result) {
                            if (!result) {
                                return;
                            }

                            if (!result.ok || result.data.status !== 'success') {
                                throw new Error(result.data.message || copy.error);
                            }

                            showCompareToast(result.data.message, 'success');

                            if (result.data.compare_ready && result.data.redirect_url) {
                                window.location.href = result.data.redirect_url;
                                return;
                            }

                            if (result.data.source_place) {
                                renderCompareBanner(result.data.source_place);
                            }
                        })
                        .catch(function (error) {
                            showCompareToast(error.message || copy.error, 'error');
                        })
                        .finally(function () {
                            if (leaving) {
                                return;
                            }

                            button.disabled = false;
                            button.innerHTML = originalHtml;
                        });
                });
            });
        });
    </script>
    @endpush
</x-layouts.app>
