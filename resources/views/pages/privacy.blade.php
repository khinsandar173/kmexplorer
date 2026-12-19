@php
    $contentCssPath = 'assets/css/content.css';
    $contentCssVersion = file_exists(public_path($contentCssPath)) ? filemtime(public_path($contentCssPath)) : time();
@endphp

<x-layouts.app :title="__('pages.privacy.title')" :description="__('pages.privacy.meta')">
    @push('styles')
        <link href="{{ asset($contentCssPath) }}?v={{ $contentCssVersion }}" rel="stylesheet">
    @endpush

    <x-page-mv
        :kicker="__('pages.privacy.kicker')"
        :title="__('pages.privacy.title')"
        :text="__('pages.privacy.hero')"
    >
        <x-slot:crumb>
            <nav class="page-mv__crumb" aria-label="Breadcrumb">
                <a href="{{ route('welcome') }}">{{ __('pages.common.home') }}</a>
                <span>/</span>
                <span>{{ __('pages.privacy.title') }}</span>
            </nav>
        </x-slot:crumb>
    </x-page-mv>

    <section class="content-page">
        <div class="container-site">
            <article class="content-article">
                <h2>{{ __('pages.privacy.account_title') }}</h2>
                <p>{{ __('pages.privacy.account') }}</p>
                <h2>{{ __('pages.privacy.bookings_title') }}</h2>
                <p>{{ __('pages.privacy.bookings') }}</p>
                <h2>{{ __('pages.privacy.session_title') }}</h2>
                <p>{{ __('pages.privacy.session') }}</p>
                <h2>{{ __('pages.privacy.share_title') }}</h2>
                <p>{{ __('pages.privacy.share') }}</p>
            </article>
        </div>
    </section>
</x-layouts.app>
