@props([
    'action',
    'reviews',
    'reviewsCount' => 0,
    'averageRating' => null,
    'ratingBreakdown' => [],
    'userReview' => null,
])

@php
    $starLabels = [
        1 => __('pages.reviews.stars.1'),
        2 => __('pages.reviews.stars.2'),
        3 => __('pages.reviews.stars.3'),
        4 => __('pages.reviews.stars.4'),
        5 => __('pages.reviews.stars.5'),
    ];
    $selectedRating = (int) old('rating', $userReview?->rating ?? 5);
    $selectedRating = ($selectedRating >= 1 && $selectedRating <= 5) ? $selectedRating : 5;
    $currentUser = auth()->user();
    $isAdmin = $currentUser?->role === \App\Enums\UserRole::ADMIN;
@endphp

<section id="reviews" class="places-detail-block reviews-section" aria-labelledby="reviews-heading">
    <div class="places-detail-section-head mb-4">
        <span class="places-detail-kicker">{{ __('pages.reviews.kicker') }}</span>
        <h2 id="reviews-heading" class="places-detail-heading mb-0">{{ __('pages.reviews.title') }}</h2>
    </div>

    {{-- Rating Summary & Distribution --}}
    <div class="reviews-summary">
        <div class="reviews-summary__score-col">
            <div class="reviews-summary__number-row">
                <span class="reviews-summary__number">{{ $averageRating !== null ? number_format($averageRating, 1) : '—' }}</span>
                <span class="reviews-summary__out-of">{{ __('pages.reviews.out_of') }}</span>
            </div>
            <div class="reviews-stars reviews-stars--lg" aria-label="{{ $averageRating !== null ? __('pages.reviews.star_aria', ['count' => number_format($averageRating, 1)]) : __('pages.reviews.no_ratings_yet') }}">
                @for ($i = 1; $i <= 5; $i++)
                    @if ($averageRating !== null && $averageRating >= $i)
                        <i class="bi bi-star-fill" aria-hidden="true"></i>
                    @elseif ($averageRating !== null && $averageRating >= ($i - 0.5))
                        <i class="bi bi-star-half" aria-hidden="true"></i>
                    @else
                        <i class="bi bi-star reviews-stars__empty" aria-hidden="true"></i>
                    @endif
                @endfor
            </div>
            <p class="reviews-summary__count">
                {{ trans_choice('pages.reviews.count', $reviewsCount, ['count' => $reviewsCount]) }}
            </p>
        </div>

        <div class="reviews-summary__bars">
            @foreach ([5, 4, 3, 2, 1] as $star)
                @php
                    $barCount = (int) ($ratingBreakdown[$star] ?? 0);
                    $barPct = $reviewsCount > 0 ? (int) round(($barCount / $reviewsCount) * 100) : 0;
                @endphp
                <div class="reviews-bar-row">
                    <span class="reviews-bar-row__label">{{ $star }} <i class="bi bi-star-fill" aria-hidden="true"></i></span>
                    <div class="reviews-bar-row__track" role="progressbar" aria-valuenow="{{ $barPct }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ __('pages.reviews.star_aria', ['count' => $star]) }}">
                        <div class="reviews-bar-row__fill" style="width: {{ $barPct }}%;"></div>
                    </div>
                    <span class="reviews-bar-row__count">{{ $barCount }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Write / Edit Review Form or Sign-In Prompt --}}
    @auth
        <div class="reviews-composer">
            <div class="reviews-composer__head">
                <h3 class="reviews-composer__title">
                    {{ $userReview ? __('pages.reviews.edit_title') : __('pages.reviews.write_title') }}
                </h3>
                @if ($userReview)
                    <span class="reviews-composer__badge">
                        <i class="bi bi-check-circle-fill" aria-hidden="true"></i>{{ __('pages.reviews.your_review_badge') }}
                    </span>
                @endif
            </div>

            <form action="{{ $action }}" method="post">
                @csrf
                <div class="reviews-star-picker">
                    <span class="reviews-field__label">{{ __('pages.reviews.rating_label') }}</span>
                    <div class="reviews-star-picker__row">
                        <div class="reviews-star-picker__stars" role="radiogroup" aria-label="{{ __('pages.reviews.rating_label') }}">
                            @for ($star = 5; $star >= 1; $star--)
                                <input
                                    type="radio"
                                    id="review-rating-{{ $star }}"
                                    name="rating"
                                    value="{{ $star }}"
                                    class="reviews-star-picker__input js-review-rating-input"
                                    data-label="{{ $starLabels[$star] }}"
                                    @checked($selectedRating === $star)
                                    required
                                >
                                <label
                                    for="review-rating-{{ $star }}"
                                    class="reviews-star-picker__label"
                                    aria-label="{{ __('pages.reviews.star_aria', ['count' => $star]) }}"
                                    title="{{ $starLabels[$star] }}"
                                >
                                    <i class="bi bi-star-fill" aria-hidden="true"></i>
                                </label>
                            @endfor
                        </div>
                        <span class="reviews-star-picker__status js-review-rating-status">{{ $starLabels[$selectedRating] }}</span>
                    </div>
                    <small class="text-muted">{{ __('pages.reviews.rating_hint') }}</small>
                    @error('rating')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="reviews-field">
                    <label for="review-title" class="reviews-field__label">{{ __('pages.reviews.title_label') }}</label>
                    <input
                        type="text"
                        id="review-title"
                        name="title"
                        maxlength="120"
                        class="reviews-field__input @error('title') is-invalid @enderror"
                        value="{{ old('title', $userReview?->title) }}"
                        placeholder="{{ __('pages.reviews.title_placeholder') }}"
                    >
                    @error('title')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="reviews-field">
                    <label for="review-comment" class="reviews-field__label">{{ __('pages.reviews.comment_label') }}</label>
                    <textarea
                        id="review-comment"
                        name="comment"
                        rows="4"
                        minlength="10"
                        maxlength="1500"
                        required
                        class="reviews-field__textarea @error('comment') is-invalid @enderror"
                        placeholder="{{ __('pages.reviews.comment_placeholder') }}"
                    >{{ old('comment', $userReview?->comment) }}</textarea>
                    @error('comment')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="reviews-composer__actions">
                    <button type="submit" class="sv-btn sv-btn--primary reviews-composer__submit">
                        <i class="bi bi-star-fill" aria-hidden="true"></i>
                        {{ $userReview ? __('pages.reviews.update') : __('pages.reviews.submit') }}
                    </button>
                </div>
            </form>
        </div>
    @else
        <div class="reviews-guest-card">
            <div>
                <h3 class="reviews-guest-card__title">{{ __('pages.reviews.sign_in_title') }}</h3>
                <p class="reviews-guest-card__text">{{ __('pages.reviews.sign_in_hint') }}</p>
            </div>
            <a href="{{ route('login', ['redirect' => url()->current().'#reviews']) }}" class="sv-btn sv-btn--primary">
                {{ __('pages.reviews.sign_in_cta') }} <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    @endauth

    {{-- Reviews List --}}
    @if ($reviews->count())
        <div class="reviews-list">
            @foreach ($reviews as $review)
                @php
                    $isMine = $currentUser && $review->user_id === $currentUser->id;
                    $canDelete = $isMine || $isAdmin;
                    $authorName = $review->user?->name ?? 'Traveler';
                    $initials = mb_strtoupper(mb_substr($authorName, 0, 2));
                @endphp
                <article class="reviews-card {{ $isMine ? 'reviews-card--mine' : '' }}">
                    <div class="reviews-card__head">
                        <div class="reviews-card__author">
                            <span class="reviews-card__avatar" aria-hidden="true">{{ $initials }}</span>
                            <div class="reviews-card__author-meta">
                                <div class="reviews-card__name">
                                    <span>{{ $authorName }}</span>
                                    @if ($isMine)
                                        <span class="reviews-composer__badge">{{ __('pages.reviews.your_review_badge') }}</span>
                                    @endif
                                </div>
                                <time class="reviews-card__date" datetime="{{ $review->created_at?->toIso8601String() }}">
                                    {{ $review->created_at?->format('d M Y') }}
                                </time>
                            </div>
                        </div>
                        <div class="reviews-card__rating-wrap">
                            <div class="reviews-stars" aria-label="{{ __('pages.reviews.star_aria', ['count' => $review->rating]) }}">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star reviews-stars__empty' }}" aria-hidden="true"></i>
                                @endfor
                            </div>
                        </div>
                    </div>

                    @if ($review->title)
                        <h3 class="reviews-card__title">{{ $review->title }}</h3>
                    @endif
                    <p class="reviews-card__comment">{{ $review->comment }}</p>

                    @if ($canDelete)
                        <div class="reviews-card__footer">
                            <form
                                action="{{ route('reviews.destroy', $review) }}"
                                method="post"
                                onsubmit="return confirm(@js(__('pages.reviews.delete_confirm')));"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger reviews-delete-btn">
                                    <i class="bi bi-trash" aria-hidden="true"></i>{{ __('pages.reviews.delete') }}
                                </button>
                            </form>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>

        @if ($reviews->hasPages())
            <div class="reviews-pagination">
                {{ $reviews->links() }}
            </div>
        @endif
    @else
        <div class="reviews-empty">
            <div class="reviews-empty__icon" aria-hidden="true"><i class="bi bi-chat-square-heart"></i></div>
            <h3 class="reviews-empty__title">{{ __('pages.reviews.empty_title') }}</h3>
            <p class="reviews-empty__text">{{ __('pages.reviews.empty_text') }}</p>
        </div>
    @endif
</section>

@once
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const inputs = document.querySelectorAll('.js-review-rating-input');
                const status = document.querySelector('.js-review-rating-status');
                if (!inputs.length || !status) return;

                inputs.forEach(function (input) {
                    input.addEventListener('change', function () {
                        if (input.checked && input.dataset.label) {
                            status.textContent = input.dataset.label;
                        }
                    });
                });
            });
        </script>
    @endpush
@endonce
