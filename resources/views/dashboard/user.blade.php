<x-dashboard-layout :title="$title" :subtitle="$subtitle" active="dashboard">
    @if (auth()->user() && ! auth()->user()->hasVerifiedEmail())
        <div class="alert border-0 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4 verify-banner" role="status">
            <span class="fw-semibold">{{ __('pages.verify.dashboard_prompt') }}</span>
            <x-resend-verification variant="brand" />
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 dashboard-stat-card">
                <div class="card-body">
                    <div class="text-muted small fw-bold text-uppercase mb-2 dashboard-stat-card__label">{{ __('pages.country.myanmar') }}</div>
                    <div class="h2 fw-bold mb-1 dashboard-stat-card__value">{{ number_format($myanmarCount) }}</div>
                    <div class="small text-muted">{{ __('messages.destinations_browse_hint') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 dashboard-stat-card">
                <div class="card-body">
                    <div class="text-muted small fw-bold text-uppercase mb-2 dashboard-stat-card__label">{{ __('pages.country.korea') }}</div>
                    <div class="h2 fw-bold mb-1 dashboard-stat-card__value">{{ number_format($koreaCount) }}</div>
                    <div class="small text-muted">{{ __('messages.destinations_browse_hint') }}</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm h-100 dashboard-stat-card">
                <div class="card-body">
                    <div class="text-muted small fw-bold text-uppercase mb-2 dashboard-stat-card__label">{{ __('messages.my_bookings') }}</div>
                    <div class="h2 fw-bold mb-1 dashboard-stat-card__value">{{ number_format($bookingCount) }}</div>
                    <div class="small text-muted">{{ __('messages.requests_submitted_hint') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('places.index') }}" class="quick-action h-100">
                <span class="quick-action__icon"><i class="bi bi-geo-alt"></i></span>
                <span>
                    <span class="d-block fw-semibold">{{ __('messages.destinations') }}</span>
                    <span class="small text-muted">{{ __('messages.browse_myanmar_korea') }}</span>
                </span>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('compare.index') }}" class="quick-action h-100">
                <span class="quick-action__icon"><i class="bi bi-shuffle"></i></span>
                <span>
                    <span class="d-block fw-semibold">{{ __('messages.nav_comparison') }}</span>
                    <span class="small text-muted">{{ __('messages.match_pair_border') }}</span>
                </span>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('tours.index') }}" class="quick-action h-100">
                <span class="quick-action__icon"><i class="bi bi-map"></i></span>
                <span>
                    <span class="d-block fw-semibold">{{ app()->getLocale() === 'en' ? 'Tour packages' : __('messages.tour_packages') }}</span>
                    <span class="small text-muted">{{ __('messages.request_destination_package') }}</span>
                </span>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('bookings.index') }}" class="quick-action h-100">
                <span class="quick-action__icon"><i class="bi bi-calendar-check"></i></span>
                <span>
                    <span class="d-block fw-semibold">{{ app()->getLocale() === 'en' ? 'My bookings' : __('messages.my_bookings') }}</span>
                    <span class="small text-muted">{{ __('messages.see_request_status') }}</span>
                </span>
            </a>
        </div>
    </div>

    @if ($recentBookings->isNotEmpty())
        <div class="card border-0 shadow-sm dashboard-panel mb-4">
            <div class="card-header bg-transparent border-0 dashboard-panel__header d-flex justify-content-between align-items-center gap-2">
                <h2 class="h5 fw-bold mb-0 dashboard-panel__title">{{ __('messages.recent_booking_requests') }}</h2>
                <a href="{{ route('bookings.index') }}" class="small fw-semibold">{{ __('messages.view_all') }}</a>
            </div>
            <div class="table-responsive dashboard-panel__body pt-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0">{{ __('pages.bookings.package') }}</th>
                            <th class="border-0">{{ __('messages.date_col') }}</th>
                            <th class="border-0">{{ __('pages.bookings.status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentBookings as $booking)
                            <tr>
                                <td class="fw-semibold">{{ $booking->tour?->title }}</td>
                                <td>{{ $booking->travel_date?->format('d M Y') }}</td>
                                <td>{{ $booking->status->label() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="card border-0 shadow-sm dashboard-panel">
        <div class="card-header bg-transparent border-0 dashboard-panel__header d-flex justify-content-between align-items-center gap-2">
            <h2 class="h5 fw-bold mb-0 dashboard-panel__title">{{ __('messages.latest_destinations') }}</h2>
            <a href="{{ route('places.index') }}" class="small fw-semibold">{{ __('messages.view_all') }}</a>
        </div>
        <div class="table-responsive dashboard-panel__body pt-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="border-0">{{ __('messages.place_col') }}</th>
                        <th class="border-0">{{ __('messages.country_col') }}</th>
                        <th class="border-0">{{ __('messages.signature_dish_col') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentPlaces as $place)
                        <tr>
                            <td class="fw-semibold">
                                <a href="{{ route('places.show', $place) }}" class="text-decoration-none">{{ $place->place_name }}</a>
                                <div class="small text-muted">{{ $place->city?->city_name }}</div>
                            </td>
                            <td>{{ $place->country->label() }}</td>
                            <td>{{ $place->featured_food ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-muted">{{ __('messages.no_destinations_yet') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-dashboard-layout>
