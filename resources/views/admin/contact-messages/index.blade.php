<x-dashboard-layout title="Contact Messages" subtitle="Review inquiries from the contact form" active="contact-messages">
    <section class="hero-panel p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
            <div>
                <span class="hero-pill mb-3">Admin Inbox</span>
                <h1 class="page-title mb-2">Contact Messages</h1>
                <p class="page-subtitle mb-0">Monitor inbound inquiries submitted through the public contact page.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <span class="badge rounded-pill px-3 py-2" style="background: rgba(var(--color-primary-rgb),0.08); color: var(--color-primary);">
                    Total: {{ $messages->total() }}
                </span>
                <span class="badge rounded-pill px-3 py-2" style="background: rgba(var(--color-secondary-rgb),0.18); color: var(--color-secondary-ink);">
                    Unread: {{ $unreadCount }}
                </span>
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
                        <th>Subject</th>
                        <th>Received</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($messages as $message)
                        <tr>
                            <td class="text-nowrap">
                                <div class="fw-semibold">{{ $message->name }}</div>
                            </td>
                            <td class="text-nowrap">
                                <a href="mailto:{{ $message->email }}" class="text-decoration-none">{{ $message->email }}</a>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ \Illuminate\Support\Str::limit($message->subject, 56) }}</div>
                            </td>
                            <td class="text-muted text-nowrap">{{ $message->created_at->format('d M Y, h:i A') }}</td>
                            <td class="text-nowrap">
                                @if ($message->is_read)
                                    <span class="badge rounded-pill px-3 py-2 bg-success-subtle text-success border border-success-subtle">Read</span>
                                @else
                                    <span class="badge rounded-pill px-3 py-2 bg-warning-subtle text-warning border border-warning-subtle">Unread</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex justify-content-end gap-2 flex-nowrap">
                                    <a href="{{ route('admin.contact-messages.show', $message) }}" class="btn btn-sm btn-brand">
                                        <i class="bi bi-eye me-1"></i>View
                                    </a>
                                    @unless ($message->is_read)
                                        <form action="{{ route('admin.contact-messages.read', $message) }}" method="post">
                                            @csrf
                                            @method('patch')
                                            <button type="submit" class="btn btn-sm btn-outline-secondary">Mark Read</button>
                                        </form>
                                    @endunless
                                    <form action="{{ route('admin.contact-messages.destroy', $message) }}" method="post" onsubmit="return confirm('Delete this contact message?');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">No contact messages found yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($messages->total() > 0)
            <div class="mt-4 pt-3 border-top">{{ $messages->links() }}</div>
        @endif
    </section>
</x-dashboard-layout>
