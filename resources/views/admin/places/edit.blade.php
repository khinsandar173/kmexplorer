<x-dashboard-layout title="Edit Destination" subtitle="Update place details" active="places">
    <section class="hero-panel p-4 mb-4">
        <span class="hero-pill mb-3">Admin Area</span>
        <h1 class="page-title mb-2">Edit {{ $place->place_name }}</h1>
        <p class="page-subtitle mb-0">Update content, location, and media for this destination.</p>
    </section>

    <section class="table-panel p-4">
        <form action="{{ route('admin.places.update', $place) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('put')
            @include('admin.places._form', ['place' => $place, 'cities' => $cities])

            <div class="d-flex flex-column flex-sm-row gap-2 mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-brand px-4">Save Changes</button>
                <a href="{{ route('admin.places.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </section>
</x-dashboard-layout>
