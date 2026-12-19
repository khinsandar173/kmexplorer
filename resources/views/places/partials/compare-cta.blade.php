@php
    $compareCsspath = 'assets/css/compare.css';
    $compareCssVersion = file_exists(public_path($compareCsspath)) ? filemtime(public_path($compareCsspath)) : time();
@endphp

@push('styles')
    <link href="{{ asset($compareCsspath) }}?v={{ $compareCssVersion }}" rel="stylesheet">
@endpush

<section class="compare-cta-section my-5">
    <div class="container-site">
        <div class="compare-cta">
            <div class="compare-cta__content">
                <h2 class="compare-cta__title">{{ __('pages.places.cta_title', ['name' => $place->place_name]) }}</h2>
                <p class="compare-cta__text">{{ __('pages.places.cta_text') }}</p>
            </div>
            <a href="{{ route('compare.index', ['place_id' => $place->id]) }}" class="sv-btn sv-btn--primary compare-cta__btn">
                Start comparison <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
