<x-layouts.app
    :title="__('pages.home.meta_title')"
    :description="__('pages.home.meta_description')"
>

<x-page-mv
    :kicker="__('pages.home.hero_kicker')"
    :title-html="__('pages.home.hero_title_html')"
    :text="__('pages.home.hero_text')"
    :image="asset('assets/images/hero/home_mv.jpg')"
    :image-alt="__('pages.home.hero_image_alt')"
>
    <div class="page-mv__actions">
        <a href="{{ route('tours.index') }}" class="sv-btn sv-btn--gold sv-btn--lg">{{ __('pages.home.cta_tours') }}</a>
        <a href="{{ route('places.index') }}" class="sv-btn sv-btn--outline sv-btn--lg">{{ __('pages.home.cta_places') }}</a>
        <a href="{{ route('compare.index') }}" class="sv-btn sv-btn--primary sv-btn--lg">{{ __('pages.home.cta_compare') }} <i class="bi bi-arrow-right"></i></a>
    </div>
</x-page-mv>

<section class="sv-section sv-section--warm" id="why">
    <div class="container-site">
        <div class="sv-why__grid">
            <div class="sv-why__content sv-fade-up">
                <p class="sv-section__kicker">{{ __('pages.home.philosophy_kicker') }}</p>
                <h2 class="sv-section__title">{!! __('pages.home.philosophy_title_html') !!}</h2>
                <p class="sv-section__desc">{{ __('pages.home.philosophy_text') }}</p>

                <div class="sv-why__features">
                    <div class="sv-feature">
                        <div class="sv-feature__icon">
                            <i class="bi bi-compass"></i>
                        </div>
                        <div>
                            <h3 class="sv-feature__title">{{ __('pages.home.feature_local_title') }}</h3>
                            <p class="sv-feature__desc">{{ __('pages.home.feature_local_text') }}</p>
                        </div>
                    </div>

                    <div class="sv-feature">
                        <div class="sv-feature__icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <div>
                            <h3 class="sv-feature__title">{{ __('pages.home.feature_authentic_title') }}</h3>
                            <p class="sv-feature__desc">{{ __('pages.home.feature_authentic_text') }}</p>
                        </div>
                    </div>

                    <div class="sv-feature">
                        <div class="sv-feature__icon">
                            <i class="bi bi-gem"></i>
                        </div>
                        <div>
                            <h3 class="sv-feature__title">{{ __('pages.home.feature_luxury_title') }}</h3>
                            <p class="sv-feature__desc">{{ __('pages.home.feature_luxury_text') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="sv-why__media sv-fade-up">
                <div class="sv-why__card-overlay">
                    <p><i class="bi bi-award" style="color: var(--color-secondary); margin-right: 6px;"></i> {{ __('pages.home.overlay') }}</p>
                </div>
                <div class="sv-why__image-main">
                    @if ($editorialPlace?->heroUrl())
                        <img src="{{ $editorialPlace->heroUrl() }}"
                             alt="{{ $editorialPlace->place_name }}, {{ $editorialPlace->city?->city_name }}"
                             loading="lazy">
                    @endif
                </div>
                <div class="sv-why__stat-badge">
                    <span class="sv-why__stat-number">{{ $stats['places'] }}</span>
                    <span class="sv-why__stat-label">{{ __('pages.home.curated_places') }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="sv-section sv-section--cream" id="journeys">
    <div class="container-site">
        <p class="sv-section__kicker sv-fade-up">{{ __('pages.home.featured_kicker') }}</p>
        <h2 class="sv-section__title sv-fade-up">{!! __('pages.home.featured_title_html') !!}</h2>

        <div class="sv-journeys__grid">
            @foreach ($featuredPlaces as $featuredPlace)
                <article class="sv-journey-card sv-fade-up">
                    <div class="sv-journey-card__image">
                        @if ($featuredPlace->heroUrl())
                            <img src="{{ $featuredPlace->heroUrl() }}"
                                 alt="{{ $featuredPlace->place_name }}, {{ $featuredPlace->city?->city_name }}"
                                 loading="lazy">
                        @endif
                        <span class="sv-journey-card__badge sv-journey-card__badge--{{ $featuredPlace->country === \App\Enums\Country::KOREA ? 'korea' : 'myanmar' }}">
                            {{ $featuredPlace->country->label() }}
                        </span>
                    </div>
                    <div class="sv-journey-card__body">
                        <h3 class="sv-journey-card__title">{{ $featuredPlace->place_name }}</h3>
                        <p class="sv-journey-card__text">{{ \Illuminate\Support\Str::limit($featuredPlace->description, 150) }}</p>
                        @if ($featuredPlace->featured_food)
                            <div class="sv-journey-card__dish">
                                <i class="bi bi-award-fill"></i>
                                <span>{{ __('pages.places.signature_dish') }}:</span>
                                <strong>{{ $featuredPlace->featured_food }}</strong>
                            </div>
                        @endif
                        <div class="sv-journey-card__meta">
                            <span class="sv-journey-card__place">
                                <i class="bi bi-geo-alt"></i>{{ $featuredPlace->city?->city_name }}
                            </span>
                            <a href="{{ route('places.show', $featuredPlace) }}" class="sv-journey-card__link">{{ __('pages.common.view_details') }} <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="sv-journeys__footer sv-fade-up">
            <a href="{{ route('places.index') }}" class="sv-btn sv-btn--primary sv-btn--lg">
                {{ __('pages.home.browse_places', ['count' => $stats['places']]) }} <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

@if ($featuredTours->isNotEmpty())
<section class="sv-section sv-section--warm" id="packages">
    <div class="container-site">
        <p class="sv-section__kicker sv-fade-up">{{ __('pages.home.packages_kicker') }}</p>
        <h2 class="sv-section__title sv-fade-up">{!! __('pages.home.packages_title_html') !!}</h2>
        <p class="sv-section__desc sv-fade-up">{{ __('pages.home.packages_text') }}</p>

        <div class="sv-journeys__grid">
            @foreach ($featuredTours as $featuredTour)
                @php $tourPlace = $featuredTour->place; @endphp
                <article class="sv-journey-card sv-fade-up">
                    <div class="sv-journey-card__image">
                        @if ($tourPlace?->heroUrl())
                            <img src="{{ $tourPlace->heroUrl() }}"
                                 alt="{{ $featuredTour->title }}"
                                 loading="lazy">
                        @endif
                        <span class="sv-journey-card__badge sv-journey-card__badge--{{ $tourPlace?->country === \App\Enums\Country::KOREA ? 'korea' : 'myanmar' }}">
                            {{ $tourPlace?->country->label() }}
                        </span>
                    </div>
                    <div class="sv-journey-card__body">
                        <h3 class="sv-journey-card__title">{{ $featuredTour->title }}</h3>
                        <p class="sv-journey-card__text">{{ \Illuminate\Support\Str::limit($featuredTour->description, 140) }}</p>
                        <p class="sv-journey-card__place">
                            <i class="bi bi-geo-alt"></i>{{ $featuredTour->itineraryLabel() }}
                            <span aria-hidden="true">·</span>
                            <i class="bi bi-clock"></i>{{ $featuredTour->durationLabel() }}
                        </p>
                        <div class="sv-journey-card__meta">
                            <span class="sv-journey-card__price">
                                {{ $featuredTour->formattedPrice() }} <small>{{ __('pages.common.per_guest') }}</small>
                            </span>
                            <a href="{{ route('tours.show', $featuredTour) }}" class="sv-journey-card__link">{{ __('pages.home.view_package') }} <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="sv-journeys__footer sv-fade-up">
            <a href="{{ route('tours.index') }}" class="sv-btn sv-btn--gold sv-btn--lg">
                {{ __('pages.home.browse_packages', ['count' => $stats['tours']]) }} <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
@endif

<section class="sv-section sv-section--warm" id="culture">
    <div class="container-site">
        <div class="sv-culture__grid">
            <div class="sv-culture__content sv-fade-up">
                <p class="sv-section__kicker">{{ __('pages.home.culture_kicker') }}</p>
                <h2 class="sv-culture__title">{!! __('pages.home.culture_title_html') !!}</h2>
                <p class="sv-culture__desc">{{ __('pages.home.culture_text') }}</p>

                <div class="sv-culture__stats">
                    <div class="sv-stat">
                        <span class="sv-stat__number">{{ $stats['places'] }}</span>
                        <span class="sv-stat__label">{{ __('pages.home.stat_destinations') }}</span>
                    </div>
                    <div class="sv-stat">
                        <span class="sv-stat__number">{{ $stats['comparisons'] }}</span>
                        <span class="sv-stat__label">{{ __('pages.home.stat_pairs') }}</span>
                    </div>
                    <div class="sv-stat">
                        <span class="sv-stat__number">{{ $stats['tours'] }}</span>
                        <span class="sv-stat__label">{{ __('pages.home.stat_tours') }}</span>
                    </div>
                </div>

                <a href="{{ route('compare.index') }}" class="sv-btn sv-btn--primary sv-btn--lg">{{ __('pages.home.explore_comparisons') }} <i class="bi bi-arrow-right"></i></a>
            </div>

            <div class="sv-culture__media sv-fade-up">
                <div class="sv-culture__image">
                    @if ($culturePlace?->heroUrl())
                        <img src="{{ $culturePlace->heroUrl() }}"
                             alt="{{ $culturePlace->place_name }}, {{ $culturePlace->city?->city_name }}"
                             loading="lazy">
                    @endif
                </div>
                @if ($featuredComparison?->placeA && $featuredComparison?->placeB)
                    <a class="sv-culture__pair-card" href="{{ route('compare.pair', [$featuredComparison->placeA, $featuredComparison->placeB]) }}">
                        <span class="sv-culture__pair-kicker">{{ $featuredComparison->category?->category_name }}</span>
                        <strong class="sv-culture__pair-title">
                            {{ $featuredComparison->placeA?->place_name }}
                            <span>{{ __('pages.common.vs') }}</span>
                            {{ $featuredComparison->placeB?->place_name }}
                        </strong>
                        <em class="sv-culture__pair-note">{{ $featuredComparison->comparison_title }}</em>
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="sv-cta">
    <div class="container-site">
        <div class="sv-cta__inner sv-fade-up">
            <h2 class="sv-cta__title">{!! __('pages.home.cta_title_html') !!}</h2>
            <p class="sv-cta__desc">{{ __('pages.home.cta_text') }}</p>
            <div class="sv-cta__actions">
                <a href="{{ route('tours.index') }}" class="sv-btn sv-btn--gold sv-btn--lg">{{ __('pages.home.cta_browse') }} <i class="bi bi-arrow-right"></i></a>
                <a href="{{ route('register') }}" class="sv-btn sv-btn--outline sv-btn--lg">{{ __('pages.home.cta_account') }}</a>
            </div>
        </div>
    </div>
</section>

</x-layouts.app>
