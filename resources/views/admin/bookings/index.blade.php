<x-dashboard-layout title="Bookings" subtitle="Confirm or cancel traveler booking requests" active="bookings">
    <section class="hero-panel p-4 p-lg-5 mb-4">
        <span class="hero-pill mb-3">Admin Area</span>
        <h1 class="page-title mb-2">Bookings</h1>
        <p class="page-subtitle mb-0">Requests are stored as pending. There is no payment step in this project.</p>
    </section>

    <section class="table-panel p-4">
        <div class="table-responsive">
            <table class="table table-brand align-middle mb-0">
                <thead>
                    <tr>
                        <th>Traveler</th>
                        <th>Package</th>
                        <th>Travel date</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $booking->user?->name }}</div>
                                <div class="small text-muted">{{ $booking->user?->email }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $booking->tour?->title }}</div>
                                <div class="small text-muted">{{ $booking->tour?->itineraryLabel() }} · {{ $booking->guests }} guest{{ $booking->guests === 1 ? '' : 's' }}</div>
                            </td>
                            <td class="text-nowrap">{{ $booking->travel_date?->format('d M Y') }}</td>
                            <td class="text-nowrap fw-semibold">{{ $booking->formattedTotal() }}</td>
                            <td class="text-nowrap">
                                <form action="{{ route('admin.bookings.update', $booking) }}" method="post" class="d-inline-flex gap-2 align-items-center flex-nowrap">
                                    @csrf
                                    @method('patch')
                                    <select name="status" class="form-select form-select-sm" style="min-width:130px;" aria-label="Booking status">
                                        @foreach (\App\Enums\BookingStatus::cases() as $status)
                                            <option value="{{ $status->value }}" @selected($booking->status === $status)>{{ $status->label() }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-brand">Update</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No bookings yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($bookings->total() > 0)
            <div class="mt-4 pt-3 border-top">{{ $bookings->links() }}</div>
        @endif
    </section>
</x-dashboard-layout>
