@props([
    'kicker' => '',
    'title' => '',
    'titleHtml' => null,
    'text' => '',
    'image' => null,
    'imageAlt' => '',
    'credit' => null,
])

<section {{ $attributes->class(['page-mv', 'page-mv--plain' => blank($image)]) }}>
    @if ($image)
        <div class="page-mv__media">
            <img src="{{ $image }}" alt="{{ $imageAlt }}" width="1600" height="900">
        </div>
    @endif
    <div class="page-mv__fade" aria-hidden="true"></div>
    <div class="page-mv__inner container-site">
        <div class="page-mv__copy">
            {{ $crumb ?? '' }}
            @if ($kicker !== '')
                <p class="page-mv__kicker">{{ $kicker }}</p>
            @endif
            <h1 class="page-mv__title">{!! $titleHtml ?? e($title) !!}</h1>
            @if ($text !== '')
                <p class="page-mv__text">{{ $text }}</p>
            @endif
            {{ $slot }}
        </div>
    </div>
    @if ($image && filled($credit))
        <p class="page-mv__credit">{{ $credit }}</p>
    @endif
</section>
