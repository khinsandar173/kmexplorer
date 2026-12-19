@php
    $placesCssPath = 'assets/css/places.css';
    $placesCssVersion = file_exists(public_path($placesCssPath)) ? filemtime(public_path($placesCssPath)) : time();
    $reviewsCssPath = 'assets/css/reviews.css';
    $reviewsCssVersion = file_exists(public_path($reviewsCssPath)) ? filemtime(public_path($reviewsCssPath)) : time();
    $heroImage = $place->heroUrl();
    $currencyLabel = $place->country === \App\Enums\Country::MYANMAR ? __('pages.places.currency_mmk') : __('pages.places.currency_krw');
    $budgetLabel = $place->country === \App\Enums\Country::MYANMAR ? __('pages.places.budget_mmk') : __('pages.places.budget_krw');
    $galleryItems = $place->images->take(6);
    $galleryPrimary = $galleryItems->first();
    $gallerySecondary = $galleryItems->slice(1, 2);
    $galleryCredits = $galleryItems->pluck('photo_credit')->filter()->unique()->values();
@endphp

<x-layouts.app :title="$place->place_name" :description="\Illuminate\Support\Str::limit($place->description, 160)">
    @push('styles')
        <link href="{{ asset($placesCssPath) }}?v={{ $placesCssVersion }}" rel="stylesheet">
        <link href="{{ asset($reviewsCssPath) }}?v={{ $reviewsCssVersion }}" rel="stylesheet">
    @endpush

    <div class="places-page">
        <x-page-mv
            :kicker="__('pages.places.kicker_country', ['country' => $place->country->label()])"
            :title="$place->place_name"
            :image="$heroImage"
            :image-alt="$place->place_name"
            :credit="$place->heroCredit()"
        >
            <x-slot:crumb>
                <nav class="page-mv__crumb" aria-label="Breadcrumb">
                    <a href="{{ route('welcome') }}">{{ __('pages.common.home') }}</a>
                    <span>/</span>
                    <a href="{{ route('places.index') }}">{{ __('pages.common.destinations') }}</a>
                    <span>/</span>
                    <span>{{ $place->place_name }}</span>
                </nav>
            </x-slot:crumb>

            <div class="page-mv__meta">
                <span class="page-mv__pill"><i class="bi bi-flag"></i>{{ $place->country->label() }}</span>
                <span class="page-mv__pill"><i class="bi bi-geo-alt"></i>{{ $place->city?->city_name }}</span>
                @if ($place->featured_food)
                    <span class="page-mv__pill page-mv__pill--gold"><i class="bi bi-award-fill"></i>{{ __('pages.places.signature_dish') }}: {{ $place->featured_food }}</span>
                @endif
                @if ($place->city?->has_airport)
                    <span class="page-mv__pill"><i class="bi bi-airplane"></i>{{ __('pages.places.airport_city') }}</span>
                @endif
                <span class="page-mv__pill"><i class="bi bi-cash-coin"></i>{{ $currencyLabel }}</span>
                @if ($reviewsCount > 0 && $averageRating !== null)
                    <a href="#reviews" class="page-mv__pill page-mv__pill--gold text-decoration-none">
                        <i class="bi bi-star-fill"></i>{{ __('pages.reviews.hero_badge', ['avg' => number_format($averageRating, 1), 'count' => $reviewsCount]) }}
                    </a>
                @endif
            </div>
            <div class="page-mv__actions">
                <a href="{{ route('compare.index', ['place_id' => $place->id]) }}" class="sv-btn sv-btn--primary sv-btn--lg">
                    {{ __('pages.places.start_comparison') }} <i class="bi bi-arrow-right"></i>
                </a>
                <a href="{{ route('places.index', ['country' => $place->country->value]) }}" class="sv-btn sv-btn--outline sv-btn--lg">
                    {{ __('pages.places.explore_country', ['country' => $place->country->label()]) }}
                </a>
            </div>
        </x-page-mv>

        <section class="places-detail-section">
            <div class="container-site">
                @if ($comparisonSource)
                    <div class="places-compare-session places-compare-session--detail">
                        <div class="places-compare-session__content">
                            <span class="places-compare-session__kicker">{{ __('pages.places.compare_kicker') }}</span>
                            <h2 class="places-compare-session__title">{{ __('pages.places.compare_waiting', ['name' => $comparisonSource->place_name]) }}</h2>
                            <p class="places-compare-session__text">
                                {{ __('pages.places.compare_add', ['name' => $comparisonSource->place_name]) }}
                            </p>
                        </div>
                    </div>
                @endif

                <div class="row g-4 g-xl-5 align-items-start">
                    <div class="col-lg-8">
                        <div class="places-detail-main">
                            @if ($place->description)
                                <section class="places-detail-block places-detail-block--editorial">
                                    <div class="places-detail-section-head">
                                        <span class="places-detail-kicker">{{ __('pages.places.overview_kicker') }}</span>
                                        <h2 class="places-detail-heading">{{ __('pages.places.overview_title', ['name' => $place->place_name]) }}</h2>
                                    </div>
                                    <p class="places-detail-text places-detail-text--lead">{{ $place->description }}</p>
                                </section>
                            @endif

                            @if ($place->featured_food)
                                <section class="places-detail-block places-signature-spotlight" aria-label="{{ __('pages.places.signature_dish') }}">
                                    <div class="places-signature-spotlight__inner">
                                        <div class="places-signature-spotlight__emblem" aria-hidden="true">
                                            <i class="bi bi-award-fill"></i>
                                        </div>
                                        <div class="places-signature-spotlight__content">
                                            <div class="places-signature-spotlight__top">
                                                <span class="places-signature-spotlight__badge">
                                                    <i class="bi bi-stars"></i>{{ __('pages.places.signature_kicker') }}
                                                </span>
                                                <span class="places-signature-spotlight__location">
                                                    <i class="bi bi-geo-alt-fill"></i>{{ $place->city?->city_name ?? $place->country->label() }}
                                                </span>
                                            </div>
                                            <div class="places-signature-spotlight__label">
                                                {{ __('pages.places.signature_dish') }} · {{ __('pages.places.signature_spotlight_title') }}
                                            </div>
                                            <h2 class="places-signature-spotlight__title">{{ $place->featured_food }}</h2>
                                            <p class="places-signature-spotlight__desc">
                                                {{ $place->food_info ?: __('pages.places.signature_spotlight_desc', ['place' => $place->place_name]) }}
                                            </p>
                                        </div>
                                    </div>
                                </section>
                            @endif

                            <section class="places-detail-block places-snapshot-panel">
                                <div class="places-detail-section-head mb-4">
                                    <span class="places-detail-kicker">{{ __('pages.places.snapshot_kicker') }}</span>
                                    <h2 class="places-detail-heading">{{ __('pages.places.snapshot_title') }}</h2>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <article class="places-snapshot-card">
                                            <div class="places-snapshot-card__icon"><i class="bi bi-cloud-sun"></i></div>
                                            <div class="places-snapshot-card__body">
                                                <h3 class="places-snapshot-card__title">{{ __('pages.places.weather_title') }}</h3>
                                                <p class="places-snapshot-card__text">{{ $place->weather_info ?: __('pages.places.weather_empty') }}</p>
                                            </div>
                                        </article>
                                    </div>
                                    <div class="col-md-6">
                                        <article class="places-snapshot-card {{ $place->featured_food ? 'places-snapshot-card--signature' : '' }}">
                                            <div class="places-snapshot-card__icon"><i class="bi bi-egg-fried"></i></div>
                                            <div class="places-snapshot-card__body">
                                                <h3 class="places-snapshot-card__title">{{ __('pages.places.cuisine_title') }}</h3>
                                                @if ($place->featured_food)
                                                    <div class="places-signature-food">
                                                        <span class="places-signature-food__kicker"><i class="bi bi-award-fill me-1"></i>{{ __('pages.places.signature_dish') }}</span>
                                                        <span class="places-signature-food__name">{{ $place->featured_food }}</span>
                                                    </div>
                                                @endif
                                                <p class="places-snapshot-card__text">{{ $place->food_info ?: __('pages.places.food_empty') }}</p>
                                            </div>
                                        </article>
                                    </div>
                                    <div class="col-md-6">
                                        <article class="places-snapshot-card">
                                            <div class="places-snapshot-card__icon"><i class="bi bi-people"></i></div>
                                            <div class="places-snapshot-card__body">
                                                <h3 class="places-snapshot-card__title">{{ __('pages.places.culture_title') }}</h3>
                                                <p class="places-snapshot-card__text">{{ $place->culture_info ?: __('pages.places.culture_empty') }}</p>
                                            </div>
                                        </article>
                                    </div>
                                    <div class="col-md-6">
                                        <article class="places-snapshot-card">
                                            <div class="places-snapshot-card__icon"><i class="bi bi-wallet2"></i></div>
                                            <div class="places-snapshot-card__body">
                                                <h3 class="places-snapshot-card__title">{{ __('pages.places.cost_title') }}</h3>
                                                <p class="places-snapshot-card__text">
                                                    <strong>{{ $currencyLabel }}</strong><br>
                                                    {{ $budgetLabel }}
                                                </p>
                                            </div>
                                        </article>
                                    </div>
                                </div>
                            </section>

                            @if ($galleryPrimary)
                                <section class="places-detail-block places-detail-block--editorial">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                                        <div class="places-detail-section-head mb-0">
                                            <span class="places-detail-kicker">{{ __('pages.places.gallery_kicker') }}</span>
                                            <h2 class="places-detail-heading mb-0">{{ __('pages.places.gallery_title', ['name' => $place->place_name]) }}</h2>
                                        </div>
                                        <span class="places-detail-gallery-count">{{ __('pages.places.gallery_count', ['count' => $place->images->count()]) }}</span>
                                    </div>

                                    <div class="row g-3 places-editorial-gallery">
                                        <div class="{{ $gallerySecondary->isNotEmpty() ? 'col-md-7' : 'col-12' }}">
                                            <a href="{{ $galleryPrimary->url() }}" class="places-editorial-gallery__primary" target="_blank" rel="noopener">
                                                <img src="{{ $galleryPrimary->url() }}" alt="{{ $place->place_name }} hero gallery image" loading="lazy">
                                            </a>
                                        </div>
                                        @if ($gallerySecondary->isNotEmpty())
                                            <div class="col-md-5">
                                                <div class="places-editorial-gallery__stack">
                                                    @foreach ($gallerySecondary as $image)
                                                        <a href="{{ $image->url() }}" class="places-editorial-gallery__secondary" target="_blank" rel="noopener">
                                                            <img src="{{ $image->url() }}" alt="{{ $place->place_name }} gallery image" loading="lazy">
                                                        </a>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    @if ($galleryCredits->isNotEmpty())
                                        <p class="photo-credit">{{ $galleryCredits->implode(' · ') }}</p>
                                    @endif
                                </section>
                            @endif

                            @if ($featuredComparisons->isNotEmpty())
                                <section class="places-detail-block">
                                    <div class="places-detail-section-head mb-4">
                                        <span class="places-detail-kicker">{{ __('pages.places.pairs_kicker') }}</span>
                                        <h2 class="places-detail-heading">{{ __('pages.places.pairs_title', ['name' => $place->place_name]) }}</h2>
                                    </div>
                                    <div class="places-featured-pairs">
                                        @foreach ($featuredComparisons as $pair)
                                            @php $opposite = $pair->oppositePlace($place); @endphp
                                            <a href="{{ route('compare.show', $pair) }}" class="places-featured-pair">
                                                <span class="places-featured-pair__kicker">{{ $pair->category?->category_name ?: __('pages.places.pair_fallback') }}</span>
                                                <strong class="places-featured-pair__title">{{ $pair->comparison_title }}</strong>
                                                @if ($opposite)
                                                    <span class="places-featured-pair__meta">{{ __('pages.places.compare_with', ['name' => $opposite->place_name]) }}</span>
                                                @endif
                                            </a>
                                        @endforeach
                                    </div>
                                </section>
                            @endif

                            <section class="places-detail-cta-card">
                                <div class="places-detail-cta-card__content">
                                    <span class="places-detail-kicker places-detail-kicker--light">{{ __('pages.places.cta_kicker') }}</span>
                                    <h2 class="places-detail-cta-card__title">{{ __('pages.places.cta_title', ['name' => $place->place_name]) }}</h2>
                                    <p class="places-detail-cta-card__text">{{ __('pages.places.cta_text') }}</p>
                                </div>
                                <a href="{{ route('compare.index', ['place_id' => $place->id]) }}" class="sv-btn sv-btn--gold places-detail-cta-card__button">
                                    {{ __('pages.places.cta_button') }} <i class="bi bi-arrow-right"></i>
                                </a>
                            </section>

                            <x-reviews-section
                                :action="route('reviews.places.store', $place)"
                                :reviews="$reviews"
                                :reviews-count="$reviewsCount"
                                :average-rating="$averageRating"
                                :rating-breakdown="$ratingBreakdown"
                                :user-review="$userReview"
                            />
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <aside class="places-detail-aside sticky-top">
                            <div class="places-detail-side-card places-detail-side-card--premium">
                                <div class="places-detail-section-head mb-4">
                                    <span class="places-detail-kicker">{{ __('pages.places.essentials_kicker') }}</span>
                                    <h2 class="places-detail-heading mb-0">{{ __('pages.places.essentials_title') }}</h2>
                                </div>

                                <div class="places-detail-side-list">
                                    <div class="places-detail-side-item">
                                        <span class="places-detail-side-item__icon"><i class="bi bi-flag"></i></span>
                                        <div>
                                            <span class="places-detail-side-item__label">{{ __('pages.common.country') }}</span>
                                            <strong>{{ $place->country->label() }}</strong>
                                        </div>
                                    </div>
                                    <div class="places-detail-side-item">
                                        <span class="places-detail-side-item__icon"><i class="bi bi-geo-alt"></i></span>
                                        <div>
                                            <span class="places-detail-side-item__label">{{ __('pages.common.city') }}</span>
                                            <strong>{{ $place->city?->city_name ?? __('pages.places.unknown_city') }}</strong>
                                        </div>
                                    </div>
                                    @if ($place->featured_food)
                                        <div class="places-detail-side-item places-detail-side-item--highlight">
                                            <span class="places-detail-side-item__icon"><i class="bi bi-award-fill"></i></span>
                                            <div>
                                                <span class="places-detail-side-item__label">{{ __('pages.places.signature_dish') }}</span>
                                                <strong>{{ $place->featured_food }}</strong>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="places-detail-side-item">
                                        <span class="places-detail-side-item__icon"><i class="bi bi-cash-coin"></i></span>
                                        <div>
                                            <span class="places-detail-side-item__label">{{ __('pages.places.currency_label') }}</span>
                                            <strong>{{ $currencyLabel }}</strong>
                                        </div>
                                    </div>
                                    <div class="places-detail-side-item">
                                        <span class="places-detail-side-item__icon"><i class="bi bi-wallet2"></i></span>
                                        <div>
                                            <span class="places-detail-side-item__label">{{ __('pages.places.budget_note') }}</span>
                                            <strong>{{ $budgetLabel }}</strong>
                                        </div>
                                    </div>
                                    <div class="places-detail-side-item">
                                        <span class="places-detail-side-item__icon"><i class="bi bi-airplane"></i></span>
                                        <div>
                                            <span class="places-detail-side-item__label">{{ __('pages.places.airport') }}</span>
                                            <strong>{{ $place->city?->has_airport ? __('pages.places.airport_yes') : __('pages.places.airport_no') }}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if ($publishedTours->isNotEmpty())
                                <div class="places-detail-side-card">
                                    <div class="places-detail-section-head mb-3">
                                        <span class="places-detail-kicker">{{ __('pages.common.tour_packages') }}</span>
                                        <h2 class="places-detail-heading mb-0">{{ __('pages.places.packages_title') }}</h2>
                                    </div>
                                    <div class="places-featured-pairs">
                                        @foreach ($publishedTours as $tour)
                                            <a href="{{ route('tours.show', $tour) }}" class="places-featured-pair">
                                                <span class="places-featured-pair__kicker">{{ $tour->durationLabel() }} · {{ $tour->formattedPrice() }}</span>
                                                <strong class="places-featured-pair__title">{{ $tour->title }}</strong>
                                                <span class="places-featured-pair__meta">{{ __('pages.places.guests_up_to', ['count' => $tour->max_guests]) }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if ($place->latitude && $place->longitude)
                                <div class="places-detail-side-card places-detail-side-card--map">
                                    <div class="places-detail-section-head mb-3">
                                        <span class="places-detail-kicker">{{ __('pages.places.location_kicker') }}</span>
                                        <h2 class="places-detail-heading mb-0">{{ __('pages.places.map_title') }}</h2>
                                    </div>
                                    <iframe
                                        class="places-map"
                                        loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade"
                                        src="https://maps.google.com/maps?q={{ $place->latitude }},{{ $place->longitude }}&z=12&output=embed"
                                        title="{{ __('pages.places.map_label', ['name' => $place->place_name]) }}"
                                    ></iframe>
                                </div>
                            @endif
                        </aside>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>
