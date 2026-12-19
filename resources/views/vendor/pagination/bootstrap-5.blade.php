@if ($paginator->total() > 0)
    <nav class="km-pager" aria-label="{{ __('pages.pager.nav') }}">
        <p class="km-pager__meta">
            {{ __('pages.pager.meta', [
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
                'total' => $paginator->total(),
            ]) }}
        </p>

        <ul class="km-pager__list">
            @if ($paginator->onFirstPage())
                <li>
                    <span class="km-pager__link is-disabled" aria-disabled="true" aria-label="{{ __('pages.pager.previous') }}">
                        <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    </span>
                </li>
            @else
                <li>
                    <a class="km-pager__link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('pages.pager.previous') }}">
                        <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    </a>
                </li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li>
                        <span class="km-pager__link is-ellipsis" aria-hidden="true">{{ $element }}</span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li>
                                <span class="km-pager__link is-active" aria-current="page">{{ $page }}</span>
                            </li>
                        @else
                            <li>
                                <a class="km-pager__link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li>
                    <a class="km-pager__link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('pages.pager.next') }}">
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </a>
                </li>
            @else
                <li>
                    <span class="km-pager__link is-disabled" aria-disabled="true" aria-label="{{ __('pages.pager.next') }}">
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif
