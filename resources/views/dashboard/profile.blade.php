@php
    $roleLabel = \Illuminate\Support\Str::of($user->role->value)->replace('_', ' ')->title();
    $initials = \Illuminate\Support\Str::of($user->name)->trim()->explode(' ')
        ->map(fn ($part) => \Illuminate\Support\Str::substr($part, 0, 1))
        ->take(2)->implode('');
    $initials = $initials !== '' ? \Illuminate\Support\Str::upper($initials) : 'KM';
    $isVerified = ! is_null($user->email_verified_at);
    $statusKey = session('status');
    $statusCopy = [
        'profile-updated' => 'pages.verify.profile_updated',
        'password-updated' => 'pages.verify.password_updated',
        'verification-link-sent' => 'pages.verify.sent',
        'verification-mail-failed' => 'pages.verify.mail_failed',
        'verification-verified' => 'pages.verify.verified',
        'verification-already' => 'pages.verify.already',
        'verification-throttled' => 'pages.verify.throttled',
        'profile-email-pending' => 'pages.verify.email_changed',
        'profile-email-mail-failed' => 'pages.verify.email_changed_failed',
    ][$statusKey] ?? null;
    $statusWarning = in_array($statusKey, ['verification-mail-failed', 'verification-throttled', 'profile-email-mail-failed'], true);
@endphp

<x-dashboard-layout :title="__('messages.my_profile')" :subtitle="__('messages.profile_subtitle')" active="profile">

    @if ($statusCopy)
        <div class="alert {{ $statusWarning ? 'alert-warning' : 'alert-success' }} border-0 shadow-sm d-flex align-items-center gap-2 mb-4" role="status" style="border-radius: 1rem;">
            <i class="bi {{ $statusWarning ? 'bi-exclamation-circle' : 'bi-check-circle-fill' }}"></i>
            <span class="fw-semibold small">{{ __($statusCopy) }}</span>
        </div>
    @endif

    {{-- Profile header --}}
    <div class="card border-0 shadow-sm mb-4 hero-panel" style="border-radius: 1.25rem;">
        <div class="card-body p-4 p-md-4">
            <div class="d-flex flex-column flex-sm-row align-items-center text-center text-sm-start gap-3 gap-md-4">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 fw-bold"
                     style="width:84px;height:84px;background:rgba(var(--color-secondary-rgb),0.18);color:var(--color-secondary);font-size:1.75rem;letter-spacing:0.05em;">
                    {{ $initials }}
                </div>
                <div class="flex-grow-1" style="min-width:0;">
                    <h1 class="h3 fw-bold mb-1 text-white text-truncate" style="font-family: var(--font-serif);">{{ $user->name }}</h1>
                    <p class="mb-3 text-white-50 small text-truncate">
                        <i class="bi bi-envelope me-1"></i>{{ $user->email }}
                    </p>
                    <div class="d-flex flex-wrap justify-content-center justify-content-sm-start gap-2">
                        <span class="hero-pill"><i class="bi bi-person-badge"></i>{{ $roleLabel }}</span>
                        @if ($isVerified)
                            <span class="hero-pill" style="background:rgba(16,185,129,0.18);color:#9bf3d0;"><i class="bi bi-patch-check-fill"></i>{{ __('pages.verify.badge_verified') }}</span>
                        @else
                            <span class="hero-pill" style="background:rgba(var(--color-secondary-rgb),0.18);color:var(--color-secondary);"><i class="bi bi-exclamation-circle"></i>{{ __('pages.verify.badge_unverified') }}</span>
                            <x-resend-verification variant="light" />
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Personal information --}}
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 1rem;">
                <div class="card-header bg-transparent border-0 p-4 pb-0">
                    <h2 class="h5 fw-bold mb-1" style="color: var(--color-primary);">{{ __('messages.personal_information') }}</h2>
                    <p class="text-muted small mb-0">{{ __('messages.personal_information_hint') }}</p>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('profile.update') }}" method="post" novalidate>
                        @csrf
                        @method('patch')

                        <div class="row g-3">
                            <div class="col-12">
                                <label for="name" class="form-label fw-semibold small">{{ __('messages.full_name') }}</label>
                                <input type="text" id="name" name="name"
                                       class="form-control form-control-lg @error('name') is-invalid @enderror"
                                       value="{{ old('name', $user->name) }}"
                                       autocomplete="name" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="email" class="form-label fw-semibold small">{{ __('messages.email_address') }}</label>
                                <input type="email" id="email" name="email"
                                       class="form-control form-control-lg @error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email) }}"
                                       autocomplete="email" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @unless ($isVerified)
                                    <div class="form-text small text-warning-emphasis mb-2">
                                        <i class="bi bi-info-circle me-1"></i>{{ __('pages.verify.unverified_note') }}
                                    </div>
                                    <x-resend-verification />
                                @endunless
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-sm-row gap-2 mt-4">
                            <button type="submit" class="btn btn-brand px-4 py-2 fw-semibold">
                                <i class="bi bi-check2 me-1"></i>{{ __('messages.save_changes') }}
                            </button>
                            <a href="{{ route($user->role->value === 'admin' ? 'admin.dashboard' : 'user.dashboard') }}"
                               class="btn btn-outline-secondary px-4 py-2 fw-semibold">{{ __('messages.cancel') }}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Account overview --}}
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 1rem;">
                <div class="card-header bg-transparent border-0 p-4 pb-0">
                    <h2 class="h5 fw-bold mb-0" style="color: var(--color-primary);">{{ __('messages.account_overview') }}</h2>
                </div>
                <div class="card-body p-4">
                    <ul class="list-unstyled d-grid gap-3 mb-0">
                        <li class="d-flex align-items-center gap-3">
                            <span class="stat-icon flex-shrink-0"><i class="bi bi-person-badge"></i></span>
                            <span class="flex-grow-1" style="min-width:0;">
                                <span class="d-block text-muted small text-uppercase fw-bold" style="letter-spacing:0.05em;">{{ __('messages.role_label') }}</span>
                                <span class="fw-semibold">{{ $roleLabel }}</span>
                            </span>
                        </li>
                        <li class="d-flex align-items-center gap-3">
                            <span class="stat-icon flex-shrink-0"><i class="bi bi-calendar3"></i></span>
                            <span class="flex-grow-1" style="min-width:0;">
                                <span class="d-block text-muted small text-uppercase fw-bold" style="letter-spacing:0.05em;">{{ __('messages.member_since') }}</span>
                                <span class="fw-semibold">{{ optional($user->created_at)->format('F Y') ?? '—' }}</span>
                            </span>
                        </li>
                        <li class="d-flex align-items-center gap-3">
                            <span class="stat-icon flex-shrink-0"><i class="bi bi-shield-lock"></i></span>
                            <span class="flex-grow-1" style="min-width:0;">
                                <span class="d-block text-muted small text-uppercase fw-bold" style="letter-spacing:0.05em;">{{ __('messages.email_status') }}</span>
                                @if ($isVerified)
                                    <span class="badge rounded-pill" style="background:rgba(16,185,129,0.12);color:#10b981;">{{ __('pages.verify.badge_verified') }}</span>
                                @else
                                    <span class="badge rounded-pill" style="background:rgba(var(--color-secondary-rgb),0.18);color:var(--color-secondary-ink);">{{ __('pages.verify.badge_unverified') }}</span>
                                @endif
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Change password --}}
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 1rem;">
                <div class="card-header bg-transparent border-0 p-4 pb-0">
                    <h2 class="h5 fw-bold mb-1" style="color: var(--color-primary);">{{ __('messages.security') }}</h2>
                    <p class="text-muted small mb-0">{{ __('messages.security_hint') }}</p>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('profile.password') }}" method="post" novalidate>
                        @csrf
                        @method('put')

                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <label for="current_password" class="form-label fw-semibold small">{{ __('messages.current_password') }}</label>
                                <input type="password" id="current_password" name="current_password"
                                       class="form-control form-control-lg @error('current_password', 'updatePassword') is-invalid @enderror"
                                       autocomplete="current-password">
                                @error('current_password', 'updatePassword')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="password" class="form-label fw-semibold small">{{ __('messages.new_password') }}</label>
                                <input type="password" id="password" name="password"
                                       class="form-control form-control-lg @error('password', 'updatePassword') is-invalid @enderror"
                                       autocomplete="new-password">
                                @error('password', 'updatePassword')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="password_confirmation" class="form-label fw-semibold small">{{ __('messages.confirm_new_password') }}</label>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                       class="form-control form-control-lg"
                                       autocomplete="new-password">
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-brand px-4 py-2 fw-semibold">
                                <i class="bi bi-shield-check me-1"></i>{{ __('messages.update_password') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</x-dashboard-layout>
