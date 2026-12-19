@php
    $contentCssPath = 'assets/css/content.css';
    $contentCssVersion = file_exists(public_path($contentCssPath)) ? filemtime(public_path($contentCssPath)) : time();
@endphp

<x-layouts.app :title="__('pages.about.title')" :description="__('pages.about.meta')">
    @push('styles')
        <link href="{{ asset($contentCssPath) }}?v={{ $contentCssVersion }}" rel="stylesheet">
    @endpush

    <x-page-mv
        :kicker="__('pages.about.kicker')"
        :title="__('pages.about.title')"
        :text="__('pages.about.hero')"
        :image="asset('assets/images/hero/home_mv.jpg')"
        :image-alt="__('pages.home.hero_image_alt')"
    >
        <x-slot:crumb>
            <nav class="page-mv__crumb" aria-label="Breadcrumb">
                <a href="{{ route('welcome') }}">{{ __('pages.common.home') }}</a>
                <span>/</span>
                <span>{{ __('pages.about.kicker') }}</span>
            </nav>
        </x-slot:crumb>
    </x-page-mv>

    <section class="content-page">
        <div class="container-site">
            <article class="content-article">
                <h2>{{ __('pages.about.purpose_title') }}</h2>
                <p>{{ __('pages.about.purpose') }}</p>

                <h2>{{ __('pages.about.curated_title') }}</h2>
                <p>{{ __('pages.about.curated') }}</p>

                <h2>{{ __('pages.about.tours_title') }}</h2>
                <p>{{ __('pages.about.tours') }}</p>

                <h2>{{ __('pages.about.credits_title') }}</h2>
                <p>{{ __('pages.about.credits_intro') }}</p>
                @if ($credits->isEmpty())
                    <p>{{ __('pages.about.credits_empty') }}</p>
                @else
                    <ul class="content-credits">
                        @foreach ($credits as $credit)
                            <li>
                                <strong>{{ $credit['name'] }} · {{ $credit['country'] }}</strong>
                                @foreach ($credit['lines'] as $line)
                                    <span>{{ $line }}</span>
                                @endforeach
                            </li>
                        @endforeach
                    </ul>
                @endif
            </article>
        </div>
    </section>
</x-layouts.app>
