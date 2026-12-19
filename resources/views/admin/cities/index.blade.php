<x-dashboard-layout title="Cities" subtitle="Manage destination cities" active="cities">
    <section class="hero-panel p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
            <div>
                <span class="hero-pill mb-3">Admin Area</span>
                <h1 class="page-title mb-2">Cities</h1>
                <p class="page-subtitle mb-0">Manage cities used when assigning places.</p>
            </div>
            <a href="{{ route('admin.cities.create') }}" class="btn btn-brand">
                <i class="bi bi-plus-lg me-1"></i>Add City
            </a>
        </div>
    </section>

    <section class="table-panel p-4">
        <div class="table-responsive">
            <table class="table table-brand align-middle mb-0">
                <thead>
                    <tr>
                        <th>City</th>
                        <th>Country</th>
                        <th>Airport</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cities as $city)
                        <tr>
                            <td class="fw-semibold text-nowrap">{{ $city->city_name }}</td>
                            <td class="text-nowrap">{{ $city->country->label() }}</td>
                            <td class="text-nowrap">
                                @if ($city->has_airport)
                                    <span class="badge bg-success-subtle text-success"><i class="bi bi-airplane"></i> Yes</span>
                                @else
                                    <span class="text-muted small">No</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex justify-content-end gap-2 flex-nowrap">
                                    <a href="{{ route('admin.cities.edit', $city) }}" class="btn btn-sm btn-brand">Edit</a>
                                    <form action="{{ route('admin.cities.destroy', $city) }}" method="post" onsubmit="return confirm('Delete this city?');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">No cities found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($cities->total() > 0)
            <div class="mt-4 pt-3 border-top">{{ $cities->links() }}</div>
        @endif
    </section>
</x-dashboard-layout>
