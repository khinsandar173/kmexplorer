<x-dashboard-layout title="Add City" subtitle="Create a new city" active="cities">
    <section class="hero-panel p-4 mb-4">
        <h1 class="page-title mb-2">Add City</h1>
    </section>

    <section class="table-panel p-4">
        <form action="{{ route('admin.cities.store') }}" method="post">
            @csrf
            @include('admin.cities._form')
            <div class="d-flex flex-column flex-sm-row gap-2 mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-brand px-4">Create City</button>
                <a href="{{ route('admin.cities.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </section>
</x-dashboard-layout>
