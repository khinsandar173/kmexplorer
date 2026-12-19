<x-dashboard-layout :title="$title" :subtitle="$subtitle" active="dashboard">
    <div class="row g-3 mb-4">
        @foreach ($stats as $stat)
            <div class="col-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100 dashboard-stat-card">
                    <div class="card-body">
                        <div class="text-muted small fw-bold text-uppercase mb-2 dashboard-stat-card__label">{{ $stat['label'] }}</div>
                        <div class="h2 fw-bold mb-1 dashboard-stat-card__value">{{ $stat['value'] }}</div>
                        <div class="small {{ $stat['accent'] ? 'text-success' : 'text-muted' }}">{{ $stat['description'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100 dashboard-panel">
                <div class="card-header bg-transparent border-0 dashboard-panel__header">
                    <h2 class="h5 fw-bold mb-0 dashboard-panel__title">{{ __('messages.admin_catalogue_snapshot') }}</h2>
                    <p class="text-muted small mb-0">{{ __('messages.admin_catalogue_snapshot_desc') }}</p>
                </div>
                <div class="card-body dashboard-panel__body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <a href="{{ route('admin.places.index') }}" class="quick-action">
                                <span class="quick-action__icon"><i class="bi bi-geo-alt"></i></span>
                                <span>
                                    <span class="d-block fw-semibold">{{ __('messages.destinations') }}</span>
                                    <span class="small text-muted">{{ __('messages.admin_quick_places_desc') }}</span>
                                </span>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('admin.comparisons.index') }}" class="quick-action">
                                <span class="quick-action__icon"><i class="bi bi-shuffle"></i></span>
                                <span>
                                    <span class="d-block fw-semibold">{{ __('messages.comparison') }}</span>
                                    <span class="small text-muted">{{ __('messages.admin_quick_comparisons_desc') }}</span>
                                </span>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('admin.tours.index') }}" class="quick-action">
                                <span class="quick-action__icon"><i class="bi bi-map"></i></span>
                                <span>
                                    <span class="d-block fw-semibold">{{ app()->getLocale() === 'en' ? 'Tour packages' : __('messages.tour_packages') }}</span>
                                    <span class="small text-muted">{{ __('messages.admin_quick_tours_desc') }}</span>
                                </span>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('admin.bookings.index') }}" class="quick-action">
                                <span class="quick-action__icon"><i class="bi bi-calendar-check"></i></span>
                                <span>
                                    <span class="d-block fw-semibold">{{ __('messages.bookings') }}</span>
                                    <span class="small text-muted">{{ __('messages.admin_quick_bookings_desc') }}</span>
                                </span>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('admin.reviews.index') }}" class="quick-action">
                                <span class="quick-action__icon"><i class="bi bi-star"></i></span>
                                <span>
                                    <span class="d-block fw-semibold">{{ __('messages.reviews') }}</span>
                                    <span class="small text-muted">{{ __('messages.admin_quick_reviews_desc') }}</span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100 dashboard-panel">
                <div class="card-header bg-transparent border-0 dashboard-panel__header">
                    <h2 class="h5 fw-bold mb-0 dashboard-panel__title">{{ __('messages.admin_destination_split') }}</h2>
                </div>
                <div class="card-body dashboard-panel__body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span>{{ __('pages.country.myanmar') }}</span>
                            <span class="fw-bold">{{ $myanmarCount }} · {{ $myanmarPct }}%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar" role="progressbar" style="width: {{ $myanmarPct }}%; background-color: var(--color-primary);" aria-valuenow="{{ $myanmarPct }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span>{{ __('pages.country.korea') }}</span>
                            <span class="fw-bold">{{ $koreaCount }} · {{ $koreaPct }}%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar" role="progressbar" style="width: {{ $koreaPct }}%; background-color: var(--color-secondary);" aria-valuenow="{{ $koreaPct }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-7">
            <div class="card border-0 shadow-sm h-100 dashboard-panel">
                <div class="card-header bg-transparent border-0 dashboard-panel__header d-flex justify-content-between align-items-center gap-2">
                    <h2 class="h5 fw-bold mb-0 dashboard-panel__title">{{ __('messages.admin_recent_destinations') }}</h2>
                    <a href="{{ route('admin.places.index') }}" class="small fw-semibold">{{ __('messages.admin_manage') }}</a>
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
                                        <a href="{{ route('admin.places.edit', $place) }}" class="text-decoration-none">{{ $place->place_name }}</a>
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
        </div>

        <div class="col-12 col-xl-5">
            <div class="card border-0 shadow-sm h-100 dashboard-panel">
                <div class="card-header bg-transparent border-0 dashboard-panel__header d-flex justify-content-between align-items-center gap-2">
                    <h2 class="h5 fw-bold mb-0 dashboard-panel__title">{{ __('messages.admin_featured_comparisons') }}</h2>
                    <a href="{{ route('admin.comparisons.index') }}" class="small fw-semibold">{{ __('messages.admin_manage') }}</a>
                </div>
                <div class="card-body dashboard-panel__body">
                    <div class="d-grid gap-3">
                        @forelse ($featuredComparisons as $comparison)
                            <div class="p-3 rounded-3 border-start border-4" style="border-color: var(--color-secondary) !important; background: var(--color-bg-warm);">
                                <div class="fw-bold small mb-1">{{ $comparison->comparison_title }}</div>
                                <div class="small text-muted">
                                    {{ $comparison->placeA?->place_name }}
                                    <span class="mx-1">↔</span>
                                    {{ $comparison->placeB?->place_name }}
                                </div>
                            </div>
                        @empty
                            <p class="text-muted small mb-0">{{ __('messages.admin_no_featured_comparisons') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
