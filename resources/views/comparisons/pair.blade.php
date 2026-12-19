@php
    $placesCssPath = 'assets/css/places.css';
    $placesCssVersion = file_exists(public_path($placesCssPath)) ? filemtime(public_path($placesCssPath)) : time();
    $compareCssPath = 'assets/css/compare.css';
    $compareCssVersion = file_exists(public_path($compareCssPath)) ? filemtime(public_path($compareCssPath)) : time();
    $leftImage = $left->heroUrl();
    $rightImage = $right->heroUrl();
    $pageTitle = $left->place_name.' '.__('pages.common.vs').' '.$right->place_name;
    $hasFood = $left->featured_food || $right->featured_food || $left->food_info || $right->food_info;
    $hasCulture = $left->culture_info || $right->culture_info;
    $hasWeather = $left->weather_info || $right->weather_info;
@endphp

<x-layouts.app :title="$pageTitle" :description="__('pages.compare.show_text')">
    @push('styles')
        <link href="{{ asset($placesCssPath) }}?v={{ $placesCssVersion }}" rel="stylesheet">
        <link href="{{ asset($compareCssPath) }}?v={{ $compareCssVersion }}" rel="stylesheet">
    @endpush

    <div class="places-page">
        <x-page-mv
            :kicker="__('pages.compare.kicker')"
            :title="$pageTitle"
            :text="__('pages.compare.show_text')"
            :image="$leftImage"
            :image-alt="$left->place_name"
        >
            <x-slot:crumb>
                <nav class="page-mv__crumb" aria-label="Breadcrumb">
                    <a href="{{ route('welcome') }}">{{ __('pages.common.home') }}</a>
                    <span>/</span>
                    <a href="{{ route('compare.index') }}">{{ __('pages.common.compare') }}</a>
                    <span>/</span>
                    <span>{{ $pageTitle }}</span>
                </nav>
            </x-slot:crumb>
        </x-page-mv>

        <section class="places-compare-page">
            <div class="container-site my-5">
                @include('comparisons.partials.selector-form', [
                    'places' => $places,
                    'selectedPlaceAId' => $left->id,
                    'selectedPlaceBId' => $right->id,
                ])

                <div class="places-compare-page__split">
                    @foreach ([['place' => $left, 'image' => $leftImage, 'tone' => 'myanmar'], ['place' => $right, 'image' => $rightImage, 'tone' => 'korea']] as $column)
                        <article class="places-compare-page__place places-compare-page__place--{{ $column['tone'] }}">
                            @if ($column['image'])
                                <img src="{{ $column['image'] }}" alt="{{ $column['place']->place_name }}" class="places-compare-page__image" loading="lazy">
                            @endif
                            <div class="places-compare-page__body">
                                <span class="places-compare-page__country">{{ $column['place']->country->label() }}</span>
                                <h2 class="places-compare-page__name">{{ $column['place']->place_name }}</h2>
                                <p class="places-compare-page__city"><i class="bi bi-geo-alt"></i> {{ $column['place']->city?->city_name }}</p>
                                <p class="places-compare-page__desc">{{ \Illuminate\Support\Str::limit($column['place']->description, 160) }}</p>
                                @if ($column['place']->featured_food)
                                    <p class="places-compare-page__dish"><i class="bi bi-award"></i> {{ __('pages.common.signature') }} {{ $column['place']->featured_food }}</p>
                                @endif
                                <a href="{{ route('places.show', $column['place']) }}" class="places-compare-page__link">{{ __('pages.common.view_place') }}</a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="places-compare-page__insights">
                    @if ($comparisons->isEmpty())
                        <div class="places-compare-page__panel">
                            <h3 class="places-compare-page__panel-title"><i class="bi bi-journal-text"></i> {{ __('pages.compare.notes_pending_title') }}</h3>
                            <p class="places-compare-page__panel-text">{{ __('pages.compare.notes_pending') }}</p>
                        </div>
                    @else
                        <p class="compare-result__count">
                            {{ trans_choice('pages.compare.result_count', $comparisons->count(), ['count' => $comparisons->count()]) }}
                        </p>
                    @endif

                    @if ($hasFood)
                        <div class="places-compare-page__panel">
                            <h3 class="places-compare-page__panel-title"><i class="bi bi-egg-fried"></i> {{ __('pages.compare.food') }}</h3>
                            <div class="places-compare-page__climate-grid">
                                @foreach ([$left, $right] as $place)
                                    <div class="places-compare-page__climate-card">
                                        <h4 class="places-compare-page__climate-label">{{ $place->place_name }}</h4>
                                        @if ($place->featured_food)
                                            <p class="places-compare-page__dish places-compare-page__dish--block"><i class="bi bi-award"></i> {{ $place->featured_food }}</p>
                                        @endif
                                        @if ($place->food_info)
                                            <p class="places-compare-page__panel-text">{{ $place->food_info }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($hasCulture)
                        <div class="places-compare-page__panel">
                            <h3 class="places-compare-page__panel-title"><i class="bi bi-people"></i> {{ __('pages.compare.culture') }}</h3>
                            <div class="places-compare-page__climate-grid">
                                @foreach ([$left, $right] as $place)
                                    <div class="places-compare-page__climate-card">
                                        <h4 class="places-compare-page__climate-label">{{ $place->place_name }}</h4>
                                        <p class="places-compare-page__panel-text">{{ $place->culture_info ?: __('pages.compare.culture_empty') }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($hasWeather)
                        <div class="places-compare-page__panel">
                            <h3 class="places-compare-page__panel-title"><i class="bi bi-cloud-sun"></i> {{ __('pages.compare.weather') }}</h3>
                            <div class="places-compare-page__climate-grid">
                                @foreach ([$left, $right] as $place)
                                    <div class="places-compare-page__climate-card">
                                        <h4 class="places-compare-page__climate-label">{{ $place->place_name }}</h4>
                                        <p class="places-compare-page__panel-text">{{ $place->weather_info ?: __('pages.compare.weather_empty') }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @foreach ($comparisons as $comparison)
                        @php
                            $leftClimate = $comparison->climateFor($left);
                            $rightClimate = $comparison->climateFor($right);
                            $hasClimate = filled($leftClimate['summary']) || filled($leftClimate['best_season']) || filled($rightClimate['summary']) || filled($rightClimate['best_season']);
                        @endphp
                        <div class="places-compare-page__panel">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <h3 class="places-compare-page__panel-title mb-0"><i class="bi bi-shuffle"></i> {{ $comparison->comparison_title }}</h3>
                                @if ($comparison->category)
                                    <span class="places-compare-page__category">
                                        @if ($comparison->category->icon)
                                            <i class="bi {{ $comparison->category->icon }}"></i>
                                        @endif
                                        {{ $comparison->category->category_name }}
                                    </span>
                                @endif
                            </div>

                            @if ($comparison->similarity_reason)
                                <p class="places-compare-page__panel-text">{{ $comparison->similarity_reason }}</p>
                            @endif

                            @if ($comparison->historical_context)
                                <div class="mt-4">
                                    <h4 class="places-compare-page__panel-title"><i class="bi bi-bank"></i> {{ __('pages.compare.history') }}</h4>
                                    <p class="places-compare-page__panel-text">{{ $comparison->historical_context }}</p>
                                </div>
                            @endif

                            @if ($hasClimate)
                                <div class="mt-4">
                                    <h4 class="places-compare-page__panel-title"><i class="bi bi-thermometer-sun"></i> {{ __('pages.compare.climate') }}</h4>
                                    <div class="places-compare-page__climate-grid">
                                        @foreach ([['place' => $left, 'climate' => $leftClimate], ['place' => $right, 'climate' => $rightClimate]] as $side)
                                            <div class="places-compare-page__climate-card">
                                                <h4 class="places-compare-page__climate-label">{{ $side['place']->place_name }}</h4>
                                                @if (filled($side['climate']['summary']))
                                                    <p class="places-compare-page__panel-text">{{ $side['climate']['summary'] }}</p>
                                                @endif
                                                @if (filled($side['climate']['best_season']))
                                                    <p class="places-compare-page__season"><strong>{{ __('pages.common.best_season') }}</strong> {{ $side['climate']['best_season'] }}</p>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>
