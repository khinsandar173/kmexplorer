<x-dashboard-layout title="Add Destination" subtitle="Create a new place" active="places">
    <section class="hero-panel p-4 mb-4">
        <span class="hero-pill mb-3">Admin Area</span>
        <h1 class="page-title mb-2">Add Destination</h1>
        <p class="page-subtitle mb-0">Fill in the details across the tabs below.</p>
    </section>

    <section class="table-panel p-4">
        <form action="{{ route('admin.places.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            @include('admin.places._form', ['cities' => $cities])

            <div class="d-flex flex-column flex-sm-row gap-2 mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-brand px-4">Create Place</button>
                <a href="{{ route('admin.places.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </section>
</x-dashboard-layout>
