<x-dashboard-layout :title="__('pages.bookings.title')" :subtitle="__('pages.bookings.subtitle')" active="bookings">
    <section class="hero-panel p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
            <div>
                <span class="hero-pill mb-3">{{ __('pages.bookings.kicker') }}</span>
                <h1 class="page-title mb-2">{{ __('pages.bookings.title') }}</h1>
                <p class="page-subtitle mb-0">{{ __('pages.bookings.intro') }}</p>
            </div>
            <a href="{{ route('tours.index') }}" class="btn btn-brand">{{ __('pages.bookings.browse') }}</a>
        </div>
    </section>

    <section class="table-panel p-4">
        <div class="table-responsive">
            <table class="table table-brand align-middle mb-0">
                <thead>
                    <tr>
                        <th>{{ __('pages.bookings.package') }}</th>
                        <th class="d-none d-md-table-cell">{{ __('pages.bookings.travel_date') }}</th>
                        <th class="d-none d-lg-table-cell">{{ __('pages.bookings.guests') }}</th>
                        <th>{{ __('pages.bookings.total') }}</th>
                        <th>{{ __('pages.bookings.status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $booking->tour?->title }}</div>
                                <div class="small text-muted">{{ $booking->tour?->itineraryLabel() }}</div>
                                <div class="small text-muted d-md-none">{{ $booking->travel_date?->format('d M Y') }}</div>
                            </td>
                            <td class="d-none d-md-table-cell">{{ $booking->travel_date?->format('d M Y') }}</td>
                            <td class="d-none d-lg-table-cell">{{ $booking->guests }}</td>
                            <td>{{ $booking->formattedTotal() }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    @if ($booking->status === \App\Enums\BookingStatus::CONFIRMED)
                                        <span class="badge rounded-pill px-3 py-2 bg-success-subtle text-success border border-success-subtle">{{ $booking->status->label() }}</span>
                                    @elseif ($booking->status === \App\Enums\BookingStatus::CANCELLED)
                                        <span class="badge rounded-pill px-3 py-2 bg-danger-subtle text-danger border border-danger-subtle">{{ $booking->status->label() }}</span>
                                    @else
                                        <span class="badge rounded-pill px-3 py-2 bg-warning-subtle text-warning border border-warning-subtle">{{ $booking->status->label() }}</span>
                                        <form action="{{ route('bookings.cancel', $booking) }}" method="post" onsubmit="return confirm('Cancel this booking request?');">
                                            @csrf
                                            @method('patch')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">{{ __('messages.cancel_booking') }}</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">{{ __('pages.bookings.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($bookings->hasPages())
            <div class="mt-4">{{ $bookings->links() }}</div>
        @endif
    </section>
</x-dashboard-layout>
