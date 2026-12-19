@php
    $compareCssPath = 'assets/css/compare.css';
    $compareCssVersion = file_exists(public_path($compareCssPath)) ? filemtime(public_path($compareCssPath)) : time();
    $placesCssPath = 'assets/css/places.css';
    $placesCssVersion = file_exists(public_path($placesCssPath)) ? filemtime(public_path($placesCssPath)) : time();
@endphp

<x-layouts.app :title="__('pages.compare.meta_title')" :description="__('pages.compare.meta_description')">
    @push('styles')
        <link href="{{ asset($compareCssPath) }}?v={{ $compareCssVersion }}" rel="stylesheet">
        <link href="{{ asset($placesCssPath) }}?v={{ $placesCssVersion }}" rel="stylesheet">
    @endpush

    <div class="compare-page">
        <x-page-mv
            :kicker="__('pages.compare.kicker')"
            :title="__('pages.compare.title')"
            :text="__('pages.compare.text')"
            :image="$selectedPlace?->heroUrl()"
            :image-alt="$selectedPlace?->place_name ?? __('pages.compare.image_alt')"
        >
            <x-slot:crumb>
                <nav class="page-mv__crumb" aria-label="Breadcrumb">
                    <a href="{{ route('welcome') }}">{{ __('pages.common.home') }}</a>
                    <span>/</span>
                    <span>{{ __('pages.common.compare') }}</span>
                </nav>
            </x-slot:crumb>
        </x-page-mv>

        <section class="compare-main">
            <div class="container-site">
                <ol class="compare-steps" aria-label="{{ __('pages.compare.how') }}">
                    <li class="compare-steps__item is-current {{ $selectedPlace ? 'is-done' : '' }}">
                        <span class="compare-steps__number">1</span>
                        <span class="compare-steps__copy">
                            <strong>{{ __('pages.compare.step_first') }}</strong>
                            <small>{{ __('pages.compare.step_first_hint') }}</small>
                        </span>
                    </li>
                    <li class="compare-steps__item {{ $selectedPlace ? 'is-current' : '' }}">
                        <span class="compare-steps__number">2</span>
                        <span class="compare-steps__copy">
                            <strong>{{ __('pages.compare.step_second') }}</strong>
                            <small>{{ __('pages.compare.step_second_hint') }}</small>
                        </span>
                    </li>
                    <li class="compare-steps__item">
                        <span class="compare-steps__number">3</span>
                        <span class="compare-steps__copy">
                            <strong>{{ __('pages.compare.step_read') }}</strong>
                            <small>{{ __('pages.compare.step_read_hint') }}</small>
                        </span>
                    </li>
                </ol>

                @if ($selectedPlace)
                    <p class="compare-hint">
                        {{ __('pages.compare.started', ['name' => $selectedPlace->place_name]) }}
                    </p>
                @endif

                @include('comparisons.partials.selector-form', [
                    'places' => $places,
                    'selectedPlaceAId' => $selectedPlace?->id,
                ])

                @if ($featuredComparisons->isNotEmpty())
                    <section class="compare-ready" aria-labelledby="ready-pairs-title">
                        <div class="compare-ready__intro">
                            <h2 class="compare-ready__title" id="ready-pairs-title">{{ __('pages.compare.ready_title') }}</h2>
                            <p class="compare-ready__text">{{ __('pages.compare.ready_text') }}</p>
                        </div>
                        <div class="compare-ready__grid">
                            @foreach ($featuredComparisons as $readyPair)
                                @php
                                    $readyLeftImage = $readyPair->placeA?->heroUrl();
                                    $readyRightImage = $readyPair->placeB?->heroUrl();
                                @endphp
                                @if ($readyPair->placeA && $readyPair->placeB)
                                    <a
                                        class="compare-ready__card"
                                        href="{{ route('compare.pair', [$readyPair->placeA, $readyPair->placeB]) }}"
                                    >
                                        @if ($readyLeftImage || $readyRightImage)
                                            <span class="compare-ready__thumbs" aria-hidden="true">
                                                @if ($readyLeftImage)
                                                    <img src="{{ $readyLeftImage }}" alt="" loading="lazy">
                                                @endif
                                                @if ($readyRightImage)
                                                    <img src="{{ $readyRightImage }}" alt="" loading="lazy">
                                                @endif
                                            </span>
                                        @endif
                                        <span class="compare-ready__body">
                                            <span class="compare-ready__category">{{ $readyPair->category?->category_name }}</span>
                                            <strong class="compare-ready__pair">
                                                {{ $readyPair->placeA->place_name }}
                                                <span>{{ __('pages.common.vs') }}</span>
                                                {{ $readyPair->placeB->place_name }}
                                            </strong>
                                            <em>{{ $readyPair->comparison_title }}</em>
                                        </span>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>
        </section>
    </div>
</x-layouts.app>
