<x-layouts.app :title="__('pages.contact.meta_title')" :description="__('pages.contact.meta_description')">
    @php
        $contactCssPath = 'assets/css/contact.css';
        $contactCssVersion = file_exists(public_path($contactCssPath)) ? filemtime(public_path($contactCssPath)) : time();
    @endphp
    @push('styles')
        <link href="{{ asset($contactCssPath) }}?v={{ $contactCssVersion }}" rel="stylesheet">
    @endpush

    <section class="contact-page">
        <div class="container-site">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-5">
                    <div class="contact-card contact-panel contact-panel--accent">
                        <span class="contact-kicker mb-3">
                            <i class="bi bi-envelope-paper"></i> {{ __('pages.contact.kicker') }}
                        </span>
                        <h1 class="contact-title text-white">{{ __('pages.contact.title') }}</h1>
                        <p class="contact-subtitle text-white-50">{{ __('pages.contact.intro') }}</p>

                        <div class="mt-4 pt-2">
                            <div class="contact-info-item">
                                <span class="contact-info-icon"><i class="bi bi-envelope"></i></span>
                                <div>
                                    <h2 class="h6 mb-1 text-white">{{ __('pages.contact.email_label') }}</h2>
                                    <p class="mb-0 text-white-50">hello@kmexplorer.com</p>
                                </div>
                            </div>
                            <div class="contact-info-item">
                                <span class="contact-info-icon"><i class="bi bi-clock-history"></i></span>
                                <div>
                                    <h2 class="h6 mb-1 text-white">{{ __('pages.contact.response_label') }}</h2>
                                    <p class="mb-0 text-white-50">{{ __('pages.contact.response_text') }}</p>
                                </div>
                            </div>
                            <div class="contact-info-item">
                                <span class="contact-info-icon"><i class="bi bi-shield-check"></i></span>
                                <div>
                                    <h2 class="h6 mb-1 text-white">{{ __('pages.contact.secure_label') }}</h2>
                                    <p class="mb-0 text-white-50">{{ __('pages.contact.secure_text') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="contact-card contact-panel contact-panel--form">
                        <div class="mb-4">
                            <span class="contact-kicker mb-3">
                                <i class="bi bi-chat-square-text"></i> {{ __('pages.contact.form_kicker') }}
                            </span>
                            <h2 class="contact-title">{{ __('pages.contact.form_title') }}</h2>
                            <p class="contact-copy">{{ __('pages.contact.form_hint') }}</p>
                        </div>

                        <form method="POST" action="{{ route('contact.store') }}" class="row g-3">
                            @csrf
                            <div class="contact-hp" aria-hidden="true">
                                <label for="company_website">Website</label>
                                <input type="text" name="company_website" id="company_website" tabindex="-1" autocomplete="off" value="">
                            </div>

                            <div class="col-md-6">
                                <label for="name" class="form-label fw-semibold">{{ __('pages.contact.name') }}</label>
                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    class="form-control contact-field @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}"
                                    placeholder="{{ __('pages.contact.name_placeholder') }}"
                                    maxlength="120"
                                    autocomplete="name"
                                    required
                                >
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold">{{ __('pages.contact.email') }}</label>
                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    class="form-control contact-field @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}"
                                    placeholder="{{ __('pages.contact.email_placeholder') }}"
                                    maxlength="150"
                                    autocomplete="email"
                                    required
                                >
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="subject" class="form-label fw-semibold">{{ __('pages.contact.subject') }}</label>
                                <input
                                    type="text"
                                    name="subject"
                                    id="subject"
                                    class="form-control contact-field @error('subject') is-invalid @enderror"
                                    value="{{ old('subject') }}"
                                    placeholder="{{ __('pages.contact.subject_placeholder') }}"
                                    maxlength="180"
                                    required
                                >
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="message" class="form-label fw-semibold">{{ __('pages.contact.message') }}</label>
                                <textarea
                                    name="message"
                                    id="message"
                                    class="form-control contact-field @error('message') is-invalid @enderror"
                                    placeholder="{{ __('pages.contact.message_placeholder') }}"
                                    maxlength="5000"
                                    required
                                >{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 pt-2">
                                <button type="submit" class="sv-btn sv-btn--gold contact-submit">
                                    {{ __('pages.contact.submit') }} <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
