<x-dashboard-layout title="Add Tour Package" subtitle="Create a single-destination day or a multi-stop bundle" active="tours">
    <section class="hero-panel p-4 mb-4">
        <span class="hero-pill mb-3">Admin Area</span>
        <h1 class="page-title mb-2">Add Tour Package</h1>
        <p class="page-subtitle mb-0">Build an itinerary from destinations already in the catalogue.</p>
    </section>

    <section class="table-panel p-4">
        <form action="{{ route('admin.tours.store') }}" method="post">
            @csrf
            @include('admin.tours._form', ['places' => $places])
            <div class="d-flex flex-column flex-sm-row gap-2 mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-brand px-4">Create Package</button>
                <a href="{{ route('admin.tours.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </section>
</x-dashboard-layout>
