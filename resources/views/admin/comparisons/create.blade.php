<x-dashboard-layout title="New Comparison" subtitle="Pair two destinations" active="comparisons">
    <section class="hero-panel p-4 mb-4">
        <span class="hero-pill mb-3">Admin Area</span>
        <h1 class="page-title mb-2">New Comparison Pairing</h1>
        <p class="page-subtitle mb-0">Select any two places. They can be in the same country.</p>
    </section>

    <section class="table-panel p-4">
        <form action="{{ route('admin.comparisons.store') }}" method="post">
            @csrf
            @include('admin.comparisons._form')

            <div class="d-flex flex-column flex-sm-row gap-2 mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-brand px-4">Create Pairing</button>
                <a href="{{ route('admin.comparisons.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </section>
</x-dashboard-layout>
