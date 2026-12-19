<x-dashboard-layout title="Tour Packages" subtitle="Manage single-destination days and multi-stop bundles" active="tours">
    <section class="hero-panel p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
            <div>
                <span class="hero-pill mb-3">Admin Area</span>
                <h1 class="page-title mb-2">Tour Packages</h1>
                <p class="page-subtitle mb-0">Packages can cover one place or a timed itinerary. Travelers submit a booking request only.</p>
            </div>
            <a href="{{ route('admin.tours.create') }}" class="btn btn-brand">
                <i class="bi bi-plus-lg me-1"></i>Add Package
            </a>
        </div>
    </section>

    <section class="table-panel p-4">
        <div class="table-responsive">
            <table class="table table-brand align-middle mb-0">
                <thead>
                    <tr>
                        <th>Package</th>
                        <th>Itinerary</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tours as $tour)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $tour->title }}</div>
                                <div class="small text-muted">{{ $tour->durationLabel() }} · {{ $tour->max_guests }} guests max</div>
                            </td>
                            <td>
                                {{ $tour->itineraryLabel() }}
                                <div class="small text-muted">{{ $tour->place?->country->label() }}{{ $tour->isBundle() ? ' · Bundle' : '' }}</div>
                            </td>
                            <td class="text-nowrap fw-semibold">{{ $tour->formattedPrice() }}</td>
                            <td class="text-nowrap">
                                @if ($tour->is_published)
                                    <span class="badge rounded-pill px-3 py-2 bg-success-subtle text-success border border-success-subtle">Published</span>
                                @else
                                    <span class="badge rounded-pill px-3 py-2 bg-secondary-subtle text-secondary border">Draft</span>
                                @endif
                                <div class="small text-muted mt-1">{{ $tour->bookings_count }} booking{{ $tour->bookings_count === 1 ? '' : 's' }}</div>
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex justify-content-end gap-2 flex-nowrap">
                                    <a href="{{ route('tours.show', $tour) }}" class="btn btn-sm btn-outline-secondary" target="_blank">View</a>
                                    <a href="{{ route('admin.tours.edit', $tour) }}" class="btn btn-sm btn-brand">Edit</a>
                                    <form action="{{ route('admin.tours.destroy', $tour) }}" method="post" onsubmit="return confirm('Delete this package?');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No tour packages yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($tours->total() > 0)
            <div class="mt-4 pt-3 border-top">{{ $tours->links() }}</div>
        @endif
    </section>
</x-dashboard-layout>
