<x-dashboard-layout
    :title="__('messages.admin_reviews_title')"
    :subtitle="__('messages.admin_reviews_subtitle')"
    active="reviews"
>
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm h-100 dashboard-stat-card">
                <div class="card-body">
                    <div class="text-muted small fw-bold text-uppercase mb-2 dashboard-stat-card__label">{{ __('messages.reviews') }}</div>
                    <div class="h2 fw-bold mb-1 dashboard-stat-card__value">{{ number_format($totalReviews) }}</div>
                    <div class="small text-muted">{{ __('messages.admin_quick_reviews_desc') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm h-100 dashboard-stat-card">
                <div class="card-body">
                    <div class="text-muted small fw-bold text-uppercase mb-2 dashboard-stat-card__label">Average Rating</div>
                    <div class="h2 fw-bold mb-1 dashboard-stat-card__value">
                        {{ $avgRating !== null ? number_format($avgRating, 1) : '—' }}
                        <span class="fs-6 fw-semibold text-muted">/ 5.0</span>
                    </div>
                    <div class="small" style="color: var(--color-secondary-hover);">
                        <i class="bi bi-star-fill me-1"></i>Places &amp; Tours
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm table-panel">
        <div class="card-header bg-transparent border-0 p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <h1 class="h5 fw-bold mb-1" style="color: var(--color-primary);">{{ __('messages.admin_reviews_title') }}</h1>
                    <p class="text-muted small mb-0">{{ __('messages.admin_reviews_subtitle') }}</p>
                </div>
                <form method="get" action="{{ route('admin.reviews.index') }}" class="d-flex flex-wrap align-items-center gap-2">
                    <select name="type" class="form-select form-select-sm" style="width: auto; min-height: 38px;" aria-label="Filter by type">
                        <option value="">All types</option>
                        <option value="place" @selected($filters['type'] === 'place')>{{ __('messages.destinations') }}</option>
                        <option value="tour" @selected($filters['type'] === 'tour')>{{ __('messages.tour_packages') }}</option>
                    </select>
                    <select name="rating" class="form-select form-select-sm" style="width: auto; min-height: 38px;" aria-label="Filter by rating">
                        <option value="">All ratings</option>
                        @foreach ([5, 4, 3, 2, 1] as $star)
                            <option value="{{ $star }}" @selected((string) $filters['rating'] === (string) $star)>{{ $star }} ★</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-brand px-3" style="min-height: 38px;">{{ __('pages.common.filter') }}</button>
                </form>
            </div>
        </div>

        <div class="card-body pt-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle table-brand mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0">Traveler</th>
                            <th class="border-0">Item</th>
                            <th class="border-0">Rating</th>
                            <th class="border-0">Review</th>
                            <th class="border-0">{{ __('messages.date_col') }}</th>
                            <th class="border-0 text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reviews as $review)
                            @php
                                $item = $review->reviewable;
                                $isPlace = $item instanceof \App\Models\Place;
                                $isTour = $item instanceof \App\Models\Tour;
                                $itemName = $isPlace ? $item->place_name : ($isTour ? $item->title : '—');
                                $itemRoute = $isPlace ? route('places.show', $item) : ($isTour ? route('tours.show', $item) : null);
                            @endphp
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $review->user?->name ?? 'Deleted user' }}</div>
                                    <div class="small text-muted">{{ $review->user?->email }}</div>
                                </td>
                                <td>
                                    <span class="badge rounded-pill mb-1" style="background: rgba(var(--color-secondary-rgb), 0.18); color: var(--color-primary);">
                                        {{ $isPlace ? 'Place' : ($isTour ? 'Tour' : 'Item') }}
                                    </span>
                                    <div class="fw-semibold small">
                                        @if ($itemRoute)
                                            <a href="{{ $itemRoute }}#reviews" class="text-decoration-none" style="color: var(--color-primary);">{{ $itemName }}</a>
                                        @else
                                            {{ $itemName }}
                                        @endif
                                    </div>
                                </td>
                                <td class="text-nowrap">
                                    <span style="color: var(--color-secondary);">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star text-muted opacity-25' }}"></i>
                                        @endfor
                                    </span>
                                    <span class="small fw-bold ms-1">{{ $review->rating }}/5</span>
                                </td>
                                <td style="max-width: 24rem;">
                                    @if ($review->title)
                                        <div class="fw-semibold small mb-1">{{ $review->title }}</div>
                                    @endif
                                    <div class="small text-muted" style="white-space: normal;">{{ \Illuminate\Support\Str::limit($review->comment, 140) }}</div>
                                </td>
                                <td class="text-nowrap small text-muted">{{ $review->created_at?->format('d M Y') }}</td>
                                <td class="text-end">
                                    <form
                                        action="{{ route('admin.reviews.destroy', $review) }}"
                                        method="post"
                                        onsubmit="return confirm(@js(__('pages.reviews.delete_confirm')));"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash me-1"></i>{{ __('pages.reviews.delete') }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    {{ __('pages.reviews.empty_title') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($reviews->hasPages())
                <div class="mt-4">
                    {{ $reviews->links() }}
                </div>
            @endif
        </div>
    </div>
</x-dashboard-layout>
