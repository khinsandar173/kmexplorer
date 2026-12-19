@props(['variant' => 'outline'])

@php
    $buttonClass = match ($variant) {
        'brand' => 'btn btn-brand',
        'light' => 'btn btn-light',
        default => 'btn btn-outline-secondary',
    };
@endphp

<form method="post" action="{{ route('verification.send') }}" class="verify-resend">
    @csrf
    <button type="submit" class="{{ $buttonClass }} px-3 py-2 fw-semibold">
        <i class="bi bi-envelope-arrow-up me-1" aria-hidden="true"></i>{{ __('pages.verify.resend') }}
    </button>
</form>
