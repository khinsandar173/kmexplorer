<x-dashboard-layout title="Message Details" subtitle="Inspect and reply to contact inquiries" active="contact-messages">
    <section class="hero-panel p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
            <div>
                <span class="hero-pill mb-3">Admin Inbox</span>
                <h1 class="page-title mb-2">{{ $contactMessage->subject }}</h1>
                <p class="page-subtitle mb-0">Submitted by {{ $contactMessage->name }} on {{ $contactMessage->created_at->format('d M Y, h:i A') }}.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-outline-light">Back to Inbox</a>
                <a href="mailto:{{ $contactMessage->email }}?subject=Re:%20{{ rawurlencode($contactMessage->subject) }}" class="btn btn-brand">
                    <i class="bi bi-reply me-1"></i>Reply
                </a>
                <form action="{{ route('admin.contact-messages.destroy', $contactMessage) }}" method="post" onsubmit="return confirm('Delete this contact message?');">
                    @csrf
                    @method('delete')
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-trash me-1"></i>Delete
                    </button>
                </form>
            </div>
        </div>
    </section>

    <div class="row g-4">
        <div class="col-lg-4">
            <section class="table-panel p-4 h-100">
                <h2 class="h5 mb-4" style="color: var(--color-primary);">Sender Details</h2>

                <div class="d-grid gap-3">
                    <div class="rounded-4 border p-3 bg-light-subtle">
                        <div class="small text-uppercase fw-bold text-muted mb-1">Name</div>
                        <div class="fw-semibold">{{ $contactMessage->name }}</div>
                    </div>
                    <div class="rounded-4 border p-3 bg-light-subtle">
                        <div class="small text-uppercase fw-bold text-muted mb-1">Email</div>
                        <a href="mailto:{{ $contactMessage->email }}" class="text-decoration-none fw-semibold">{{ $contactMessage->email }}</a>
                    </div>
                    <div class="rounded-4 border p-3 bg-light-subtle">
                        <div class="small text-uppercase fw-bold text-muted mb-1">Status</div>
                        @if ($contactMessage->is_read)
                            <span class="badge rounded-pill px-3 py-2 bg-success-subtle text-success border border-success-subtle">Read</span>
                        @else
                            <span class="badge rounded-pill px-3 py-2 bg-warning-subtle text-warning border border-warning-subtle">Unread</span>
                        @endif
                    </div>
                    <div class="rounded-4 border p-3 bg-light-subtle">
                        <div class="small text-uppercase fw-bold text-muted mb-1">Received</div>
                        <div class="fw-semibold">{{ $contactMessage->created_at->format('d M Y, h:i A') }}</div>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-lg-8">
            <section class="table-panel p-4 h-100">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                    <div>
                        <h2 class="h4 mb-1" style="color: var(--color-primary);">Inquiry Message</h2>
                        <p class="text-muted mb-0">Full message content submitted from the public contact form.</p>
                    </div>
                    <a href="mailto:{{ $contactMessage->email }}?subject=Re:%20{{ rawurlencode($contactMessage->subject) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-envelope me-1"></i>Email Sender
                    </a>
                </div>

                <div class="rounded-4 border p-4" style="background: #fff; min-height: 320px;">
                    <div class="small text-uppercase fw-bold text-muted mb-2">Message Body</div>
                    <p class="mb-0" style="white-space: pre-line; line-height: 1.9;">{{ $contactMessage->message }}</p>
                </div>
            </section>
        </div>
    </div>
</x-dashboard-layout>
