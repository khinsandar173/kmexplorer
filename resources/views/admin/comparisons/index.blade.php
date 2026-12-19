<x-dashboard-layout title="Comparisons" subtitle="Pair any two destinations" active="comparisons">
    <section class="hero-panel p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
            <div>
                <span class="hero-pill mb-3">Admin Area</span>
                <h1 class="page-title mb-2">Comparison Matchmaker</h1>
                <p class="page-subtitle mb-0">Curate a written comparison for any two destinations. Visitors can still compare places that do not have notes yet.</p>
            </div>
            <a href="{{ route('admin.comparisons.create') }}" class="btn btn-brand">
                <i class="bi bi-plus-lg me-1"></i>New Pairing
            </a>
        </div>
    </section>

    <section class="table-panel p-4">
        <div class="table-responsive">
            <table class="table table-brand align-middle mb-0">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>First place</th>
                        <th>Second place</th>
                        <th>Category</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($comparisons as $comparison)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $comparison->comparison_title }}</div>
                                @if ($comparison->is_featured)
                                    <span class="badge rounded-pill mt-1" style="background:rgba(var(--color-secondary-rgb),0.18);color:var(--color-secondary-ink);">Featured</span>
                                @endif
                            </td>
                            <td class="text-nowrap">{{ $comparison->placeA?->place_name ?? '—' }}</td>
                            <td class="text-nowrap">{{ $comparison->placeB?->place_name ?? '—' }}</td>
                            <td class="text-nowrap">{{ $comparison->category?->category_name ?? '—' }}</td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex justify-content-end gap-2 flex-nowrap">
                                    <a href="{{ route('admin.comparisons.edit', $comparison) }}" class="btn btn-sm btn-brand">Edit</a>
                                    <form action="{{ route('admin.comparisons.destroy', $comparison) }}" method="post" onsubmit="return confirm('Delete this comparison?');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No comparison pairings yet. Create your first match.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($comparisons->total() > 0)
            <div class="mt-4 pt-3 border-top">{{ $comparisons->links() }}</div>
        @endif
    </section>
</x-dashboard-layout>
