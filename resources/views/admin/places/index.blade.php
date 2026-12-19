<x-dashboard-layout title="Destinations" subtitle="Manage places and attractions" active="places">
    <section class="hero-panel p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
            <div>
                <span class="hero-pill mb-3">Admin Area</span>
                <h1 class="page-title mb-2">Destinations</h1>
                <p class="page-subtitle mb-0">Create and manage places across Myanmar and South Korea.</p>
            </div>
            <div class="d-flex flex-column flex-sm-row gap-2">
                <a href="{{ route('admin.cities.index') }}" class="btn btn-outline-light">Cities</a>
                <a href="{{ route('admin.places.create') }}" class="btn btn-brand">
                    <i class="bi bi-plus-lg me-1"></i>Add Place
                </a>
            </div>
        </div>
    </section>

    <section class="table-panel p-4">
        <div class="table-responsive">
            <table class="table table-brand align-middle mb-0">
                <thead>
                    <tr>
                        <th>Place</th>
                        <th>Country</th>
                        <th>City</th>
                        <th>Signature dish</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($places as $place)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if ($place->thumbnailUrl())
                                        <img src="{{ $place->thumbnailUrl() }}" alt="" class="rounded-3 flex-shrink-0" style="width:48px;height:48px;object-fit:cover;">
                                    @else
                                        <span class="rounded-3 bg-light d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:48px;height:48px;">
                                            <i class="bi bi-image text-muted"></i>
                                        </span>
                                    @endif
                                    <div style="min-width:140px;">
                                        <div class="fw-semibold">{{ $place->place_name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-nowrap">
                                <span class="badge rounded-pill px-3 py-2" style="background:rgba(var(--color-primary-rgb),0.08);color:var(--color-primary);">
                                    {{ $place->country->label() }}
                                </span>
                            </td>
                            <td class="text-nowrap">{{ $place->city?->city_name ?? '—' }}</td>
                            <td>{{ $place->featured_food ?: '—' }}</td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex justify-content-end gap-2 flex-nowrap">
                                    <a href="{{ route('places.show', $place) }}" class="btn btn-sm btn-outline-secondary" target="_blank">View</a>
                                    <a href="{{ route('admin.places.edit', $place) }}" class="btn btn-sm btn-brand">Edit</a>
                                    <form action="{{ route('admin.places.destroy', $place) }}" method="post" onsubmit="return confirm('Delete this place?');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No places found. Add your first destination.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($places->total() > 0)
            <div class="mt-4 pt-3 border-top">{{ $places->links() }}</div>
        @endif
    </section>
</x-dashboard-layout>
