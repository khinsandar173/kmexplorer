<x-dashboard-layout title="Categories" subtitle="Manage comparison categories" active="categories">
    <section class="hero-panel p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
            <div>
                <span class="hero-pill mb-3">Admin Area</span>
                <h1 class="page-title mb-2">Categories</h1>
                <p class="page-subtitle mb-0">Shared categories for comparisons and future tour grouping.</p>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-brand">
                <i class="bi bi-plus-lg me-1"></i>Add Category
            </a>
        </div>
    </section>

    <section class="table-panel p-4">
        <div class="table-responsive">
            <table class="table table-brand align-middle mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Icon</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="fw-semibold text-nowrap">{{ $category->category_name }}</td>
                            <td class="text-muted text-nowrap">{{ $category->category_slug }}</td>
                            <td class="text-nowrap">
                                @if ($category->icon)
                                    <i class="bi {{ $category->icon }}"></i>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex justify-content-end gap-2 flex-nowrap">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-brand">Edit</a>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="post" onsubmit="return confirm('Delete this category?');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">No categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($categories->total() > 0)
            <div class="mt-4 pt-3 border-top">{{ $categories->links() }}</div>
        @endif
    </section>
</x-dashboard-layout>
