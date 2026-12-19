<x-dashboard-layout title="Add Category" subtitle="Create a new category" active="categories">
    <section class="hero-panel p-4 mb-4">
        <h1 class="page-title mb-2">Add Category</h1>
    </section>

    <section class="table-panel p-4">
        <form action="{{ route('admin.categories.store') }}" method="post">
            @csrf
            @include('admin.categories._form')
            <div class="d-flex flex-column flex-sm-row gap-2 mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-brand px-4">Create Category</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </section>
</x-dashboard-layout>
