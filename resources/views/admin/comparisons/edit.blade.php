<x-dashboard-layout title="Edit Comparison" subtitle="Update pairing details" active="comparisons">
    <section class="hero-panel p-4 mb-4">
        <span class="hero-pill mb-3">Admin Area</span>
        <h1 class="page-title mb-2">Edit {{ $comparison->comparison_title }}</h1>
        <p class="page-subtitle mb-0">Update the comparison details and climate notes.</p>
    </section>

    <section class="table-panel p-4">
        <form action="{{ route('admin.comparisons.update', $comparison) }}" method="post">
            @csrf
            @method('put')
            @include('admin.comparisons._form', ['comparison' => $comparison])

            <div class="d-flex flex-column flex-sm-row gap-2 mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-brand px-4">Save Changes</button>
                <a href="{{ route('admin.comparisons.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </section>
</x-dashboard-layout>
