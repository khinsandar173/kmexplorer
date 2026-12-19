@php
    $placesCssPath = 'assets/css/places.css';
    $placesCssVersion = file_exists(public_path($placesCssPath)) ? filemtime(public_path($placesCssPath)) : time();
    $toursCssPath = 'assets/css/tours.css';
    $toursCssVersion = file_exists(public_path($toursCssPath)) ? filemtime(public_path($toursCssPath)) : time();
    $reviewsCssPath = 'assets/css/reviews.css';
    $reviewsCssVersion = file_exists(public_path($reviewsCssPath)) ? filemtime(public_path($reviewsCssPath)) : time();
    $place = $tour->place;
    $heroImage = $place?->heroUrl();
    $minDate = now()->addDay()->toDateString();
@endphp

<x-layouts.app :title="$tour->title" :description="\Illuminate\Support\Str::limit($tour->description, 160)">
    @push('styles')
        <link href="{{ asset($placesCssPath) }}?v={{ $placesCssVersion }}" rel="stylesheet">
        <link href="{{ asset($toursCssPath) }}?v={{ $toursCssVersion }}" rel="stylesheet">
        <link href="{{ asset($reviewsCssPath) }}?v={{ $reviewsCssVersion }}" rel="stylesheet">
    @endpush

    <div class="places-page">
        <x-page-mv
            :kicker="__('pages.tours.package_kicker')"
            :title="$tour->title"
            :image="$heroImage"
            :image-alt="$place?->place_name ?? $tour->title"
            :credit="$place?->heroCredit()"
        >
            <x-slot:crumb>
                <nav class="page-mv__crumb" aria-label="Breadcrumb">
                    <a href="{{ route('welcome') }}">{{ __('pages.common.home') }}</a>
                    <span>/</span>
                    <a href="{{ route('tours.index') }}">{{ __('pages.common.tour_packages') }}</a>
                    <span>/</span>
                    <span>{{ $tour->title }}</span>
                </nav>
            </x-slot:crumb>
            <div class="page-mv__meta">
                <span class="page-mv__pill"><i class="bi bi-flag"></i>{{ $place?->country->label() }}</span>
                @if ($tour->isBundle())
                    <span class="page-mv__pill"><i class="bi bi-signpost-split"></i>{{ __('pages.tours.bundle') }}</span>
                @endif
                <span class="page-mv__pill"><i class="bi bi-clock"></i>{{ $tour->durationLabel() }}</span>
                <span class="page-mv__pill"><i class="bi bi-cash-coin"></i>{{ $tour->formattedPrice() }}</span>
                @if ($reviewsCount > 0 && $averageRating !== null)
                    <a href="#reviews" class="page-mv__pill page-mv__pill--gold text-decoration-none">
                        <i class="bi bi-star-fill"></i>{{ __('pages.reviews.hero_badge', ['avg' => number_format($averageRating, 1), 'count' => $reviewsCount]) }}
                    </a>
                @endif
            </div>
        </x-page-mv>

        <section class="places-detail-section">
            <div class="container-site">
                <div class="row g-4 g-xl-5 align-items-start">
                    <div class="col-lg-8">
                        <div class="places-detail-main">
                            <section class="places-detail-block places-detail-block--editorial">
                                <div class="places-detail-section-head">
                                    <span class="places-detail-kicker">{{ __('pages.tours.package_kicker') }}</span>
                                    <h2 class="places-detail-heading">{{ __('pages.tours.covers_title') }}</h2>
                                </div>
                                <p class="places-detail-text places-detail-text--lead">{{ $tour->description ?: __('pages.tours.details_soon') }}</p>
                                <p class="places-detail-text">{{ __('pages.tours.request_only') }}</p>
                            </section>

                            @if ($tour->stops->isNotEmpty())
                                <section class="places-detail-block">
                                    <div class="places-detail-section-head">
                                        <span class="places-detail-kicker">{{ __('pages.tours.itinerary_kicker') }}</span>
                                        <h2 class="places-detail-heading">{{ __('pages.tours.itinerary_title') }}</h2>
                                    </div>
                                    <ol class="tours-itinerary">
                                        @foreach ($tour->stops as $stop)
                                            <li class="tours-itinerary__item">
                                                <span class="tours-itinerary__day">{{ $stop->dayLabel() }}</span>
                                                <div class="tours-itinerary__body">
                                                    @if ($stop->place)
                                                        <a href="{{ route('places.show', $stop->place) }}" class="tours-itinerary__place">{{ $stop->place->place_name }}</a>
                                                        <p class="tours-itinerary__meta">{{ $stop->place->city?->city_name }} · {{ $stop->place->country->label() }}</p>
                                                    @endif
                                                </div>
                                            </li>
                                        @endforeach
                                    </ol>
                                </section>
                            @endif

                            <x-reviews-section
                                :action="route('reviews.tours.store', $tour)"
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
                            <div class="tours-book">
                                <h2 class="tours-book__title">{{ __('pages.tours.request_title') }}</h2>
                                <p class="tours-book__price">{{ $tour->formattedPrice() }} <span class="small fw-normal text-muted">{{ __('pages.common.per_guest') }}</span></p>
                                <p class="tours-book__hint">{{ __('pages.tours.guest_hint', ['count' => $tour->max_guests, 'duration' => $tour->durationLabel()]) }}</p>

                                @auth
                                    <form action="{{ route('bookings.store', $tour) }}" method="post">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="travel_date" class="form-label">{{ __('pages.tours.travel_date') }}</label>
                                            <input type="date" id="travel_date" name="travel_date"
                                                   class="form-control @error('travel_date') is-invalid @enderror"
                                                   value="{{ old('travel_date') }}"
                                                   min="{{ $minDate }}" required>
                                            @error('travel_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="guests" class="form-label">{{ __('pages.tours.guests') }}</label>
                                            <input type="number" id="guests" name="guests" min="1" max="{{ $tour->max_guests }}"
                                                   class="form-control @error('guests') is-invalid @enderror"
                                                   value="{{ old('guests', 1) }}" required>
                                            @error('guests')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="notes" class="form-label">{{ __('pages.tours.notes') }}</label>
                                            <textarea id="notes" name="notes" rows="3"
                                                      class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                                            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <button type="submit" class="sv-btn sv-btn--primary w-100">{{ __('pages.tours.submit') }}</button>
                                    </form>
                                @else
                                    <p class="tours-book__hint">{{ __('pages.tours.sign_in_hint') }}</p>
                                    <a href="{{ route('login', ['redirect' => route('tours.show', $tour)]) }}" class="sv-btn sv-btn--primary w-100">{{ __('pages.tours.sign_in') }}</a>
                                @endauth
                            </div>

                            @if ($tour->stops->isNotEmpty())
                                <div class="places-detail-side-card mt-3">
                                    <div class="places-detail-section-head mb-3">
                                        <span class="places-detail-kicker">{{ __('pages.tours.destinations_kicker') }}</span>
                                        <h2 class="places-detail-heading mb-0">{{ $tour->isBundle() ? __('pages.tours.on_route') : $place?->place_name }}</h2>
                                    </div>
                                    <div class="tours-route">
                                        @foreach ($tour->stops->unique('place_id') as $stop)
                                            @if ($stop->place)
                                                <a href="{{ route('places.show', $stop->place) }}" class="tours-route__link">{{ $stop->place->place_name }}</a>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </aside>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>
