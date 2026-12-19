@php
    $contentCssPath = 'assets/css/content.css';
    $contentCssVersion = file_exists(public_path($contentCssPath)) ? filemtime(public_path($contentCssPath)) : time();
@endphp

<x-layouts.app :title="__('pages.terms.title')" :description="__('pages.terms.meta')">
    @push('styles')
        <link href="{{ asset($contentCssPath) }}?v={{ $contentCssVersion }}" rel="stylesheet">
    @endpush

    <x-page-mv
        :kicker="__('pages.terms.kicker')"
        :title="__('pages.terms.title')"
        :text="__('pages.terms.hero')"
    >
        <x-slot:crumb>
            <nav class="page-mv__crumb" aria-label="Breadcrumb">
                <a href="{{ route('welcome') }}">{{ __('pages.common.home') }}</a>
                <span>/</span>
                <span>{{ __('pages.terms.title') }}</span>
            </nav>
        </x-slot:crumb>
    </x-page-mv>

    <section class="content-page">
        <div class="container-site">
            <article class="content-article">
                <h2>{{ __('pages.terms.use_title') }}</h2>
                <p>{{ __('pages.terms.use') }}</p>
                <h2>{{ __('pages.terms.booking_title') }}</h2>
                <p>{{ __('pages.terms.booking') }}</p>
                <h2>{{ __('pages.terms.accounts_title') }}</h2>
                <p>{{ __('pages.terms.accounts') }}</p>
            </article>
        </div>
    </section>
</x-layouts.app>
