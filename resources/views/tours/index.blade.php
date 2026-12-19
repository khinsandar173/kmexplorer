@php
    $placesCssPath = 'assets/css/places.css';
    $placesCssVersion = file_exists(public_path($placesCssPath)) ? filemtime(public_path($placesCssPath)) : time();
    $toursCssPath = 'assets/css/tours.css';
    $toursCssVersion = file_exists(public_path($toursCssPath)) ? filemtime(public_path($toursCssPath)) : time();
    $reviewsCssPath = 'assets/css/reviews.css';
    $reviewsCssVersion = file_exists(public_path($reviewsCssPath)) ? filemtime(public_path($reviewsCssPath)) : time();
@endphp

<x-layouts.app :title="__('pages.tours.meta_title')" :description="__('pages.tours.meta_description')">
    @push('styles')
        <link href="{{ asset($placesCssPath) }}?v={{ $placesCssVersion }}" rel="stylesheet">
        <link href="{{ asset($toursCssPath) }}?v={{ $toursCssVersion }}" rel="stylesheet">
        <link href="{{ asset($reviewsCssPath) }}?v={{ $reviewsCssVersion }}" rel="stylesheet">
    @endpush

    <div class="places-page">
        <x-page-mv
            :kicker="__('pages.tours.kicker')"
            :title="__('pages.tours.title')"
            :text="__('pages.tours.text')"
            :image="$tours->first()?->place?->heroUrl()"
            :image-alt="$tours->first()?->place?->place_name ?? __('pages.tours.image_alt')"
        >
            <x-slot:crumb>
                <nav class="page-mv__crumb" aria-label="Breadcrumb">
                    <a href="{{ route('welcome') }}">{{ __('pages.common.home') }}</a>
                    <span>/</span>
                    <span>{{ __('pages.common.tour_packages') }}</span>
                </nav>
            </x-slot:crumb>
            <div class="page-mv__meta">
                <span class="page-mv__pill"><strong>{{ $tours->total() }}</strong> {{ __('pages.tours.count') }}</span>
                @if ($filterPlace)
                    <span class="page-mv__pill">{{ $filterPlace->place_name }}</span>
                @endif
            </div>
        </x-page-mv>

        <div class="container-site">
            <form class="places-filter" method="get" action="{{ route('tours.index') }}">
                <div class="places-filter__grid">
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
                    @if (! empty($filters['place']))
                        <input type="hidden" name="place" value="{{ $filters['place'] }}">
                    @endif
                    <div class="places-filter__field">
                        <span class="places-filter__label" aria-hidden="true">&nbsp;</span>
                        <button type="submit" class="sv-btn sv-btn--gold places-filter__submit">
                            <i class="bi bi-search me-1"></i>{{ __('pages.common.filter') }}
                        </button>
                    </div>
                </div>
            </form>

            @if ($tours->count())
                <div class="places-grid">
                    @foreach ($tours as $tour)
                        @php
                            $place = $tour->place;
                            $thumbnail = $place?->heroUrl();
                            $countryToneClass = $place?->country === \App\Enums\Country::KOREA ? 'places-card__badge--korea' : '';
                        @endphp
                        <article class="places-card sv-fade-up">
                            <a href="{{ route('tours.show', $tour) }}" class="places-card__media-link text-decoration-none text-reset">
                                <div class="places-card__image">
                                    @if ($thumbnail)
                                        <img src="{{ $thumbnail }}" alt="{{ $tour->title }}" loading="lazy">
                                    @endif
                                    <span class="places-card__badge {{ $countryToneClass }}">
                                        {{ $place?->country->label() }}
                                    </span>
                                </div>
                            </a>
                            <div class="places-card__body">
                                @if ($tour->reviewsCount() > 0 && $tour->averageRating() !== null)
                                    @php $tourAvg = $tour->averageRating(); @endphp
                                    <a href="{{ route('tours.show', $tour) }}#reviews" class="places-card__rating-bar" aria-label="{{ __('pages.reviews.star_aria', ['count' => number_format($tourAvg, 1)]) }}">
                                        <span class="reviews-stars" aria-hidden="true">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($tourAvg >= $i)
                                                    <i class="bi bi-star-fill"></i>
                                                @elseif ($tourAvg >= ($i - 0.5))
                                                    <i class="bi bi-star-half"></i>
                                                @else
                                                    <i class="bi bi-star reviews-stars__empty"></i>
                                                @endif
                                            @endfor
                                        </span>
                                        <strong class="places-card__rating-score">{{ number_format($tourAvg, 1) }}</strong>
                                        <span class="places-card__rating-count">({{ trans_choice('pages.reviews.count', $tour->reviewsCount(), ['count' => $tour->reviewsCount()]) }})</span>
                                    </a>
                                @endif
                                <div class="places-card__header">
                                    <div>
                                        <h2 class="places-card__title">{{ $tour->title }}</h2>
                                        <p class="places-card__meta">
                                            <i class="bi bi-geo-alt me-1"></i>{{ $tour->itineraryLabel() }}
                                        </p>
                                    </div>
                                </div>
                                <p class="places-card__text">{{ $tour->description }}</p>
                                <div class="places-card__info-chips">
                                    <span class="places-card__chip"><i class="bi bi-clock"></i>{{ $tour->durationLabel() }}</span>
                                    <span class="places-card__chip places-card__chip--signature"><i class="bi bi-cash-coin"></i>{{ $tour->formattedPrice() }}</span>
                                    <span class="places-card__chip"><i class="bi bi-people"></i>{{ __('pages.tours.up_to', ['count' => $tour->max_guests]) }}</span>
                                    @if ($tour->isBundle())
                                        <span class="places-card__chip"><i class="bi bi-signpost-split"></i>{{ __('pages.tours.bundle') }}</span>
                                    @endif
                                </div>
                                <div class="places-card__actions">
                                    <a href="{{ route('tours.show', $tour) }}" class="sv-btn sv-btn--primary places-card__action-link">{{ __('pages.tours.view') }}</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="places-pagination">
                    {{ $tours->links() }}
                </div>
            @else
                <p class="tours-empty">{{ __('pages.tours.empty') }}</p>
            @endif
        </div>
    </div>
</x-layouts.app>
