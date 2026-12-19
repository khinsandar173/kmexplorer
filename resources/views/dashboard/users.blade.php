<x-dashboard-layout title="Users" subtitle="Browse registered platform accounts" active="users">
    <section class="hero-panel p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
            <div>
                <span class="hero-pill mb-3">Admin Area</span>
                <h1 class="page-title mb-2">Users</h1>
                <p class="page-subtitle mb-0">A simple Bootstrap table for reviewing current registered accounts.</p>
            </div>

            <div class="text-lg-end">
                <div class="small text-uppercase fw-semibold text-white-50 mb-2">Total Records</div>
                <div class="fs-4 fw-bold">{{ $users->total() }}</div>
                <div class="text-white-50">Paginated user directory</div>
            </div>
        </div>
    </section>

    <section class="table-panel p-4">
        <div class="table-responsive">
            <table class="table table-brand align-middle mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge rounded-pill px-3 py-2" style="background: rgba(var(--color-primary-rgb),0.08); color: var(--color-primary);">
                                    {{ str($user->role->value)->replace('_', ' ')->title() }}
                                </span>
                            </td>
                            <td>{{ optional($user->created_at)->format('d M Y h:i A') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->total() > 0)
            <div class="mt-4 pt-3 border-top">
                {{ $users->links() }}
            </div>
        @endif
    </section>
</x-dashboard-layout>
