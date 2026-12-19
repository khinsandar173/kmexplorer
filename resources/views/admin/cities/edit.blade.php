<x-dashboard-layout title="Edit City" subtitle="Update city details" active="cities">
    <section class="hero-panel p-4 mb-4">
        <h1 class="page-title mb-2">Edit {{ $city->city_name }}</h1>
    </section>

    <section class="table-panel p-4">
        <form action="{{ route('admin.cities.update', $city) }}" method="post">
            @csrf
            @method('put')
            @include('admin.cities._form', ['city' => $city])
            <div class="d-flex flex-column flex-sm-row gap-2 mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-brand px-4">Save Changes</button>
                <a href="{{ route('admin.cities.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </section>
</x-dashboard-layout>
