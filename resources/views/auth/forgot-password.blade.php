<x-auth-layout :title="__('pages.password.request_title')">
    <section class="auth-card-shell" aria-label="{{ __('pages.password.request_title') }}">
        <section class="auth-card-visual" aria-hidden="true">
            <section class="auth-card-visual__inner">
                <p class="auth-card-kicker">{{ __('pages.password.visual_kicker') }}</p>
                <h1 class="auth-card-visual__title">{{ __('pages.password.visual_title') }}</h1>
                <p class="auth-card-visual__line"></p>
                <p class="auth-card-visual__text">{{ __('pages.password.visual_text') }}</p>
            </section>
        </section>

        <section class="auth-card-panel">
            <section class="auth-card-panel__inner">
                <header class="auth-copy">
                    <h2 class="auth-title">{{ __('pages.password.request_title') }}</h2>
                    <p class="auth-subtitle">{{ __('pages.password.request_subtitle') }}</p>
                </header>

                @if (session('status'))
                    <p class="auth-status" role="status">{{ session('status') }}</p>
                @endif

                @if (session('error'))
                    <p class="auth-alert" role="alert">{{ session('error') }}</p>
                @endif

                <form class="auth-form" action="{{ route('password.email') }}" method="post">
                    @csrf
                    <section class="field-group">
                        <label class="field-label" for="email">{{ __('pages.password.email') }}</label>
                        <input class="field-input" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="explorer@kmexplorer.com" autocomplete="email" required>
                        @error('email') <span class="auth-alert">{{ $message }}</span> @enderror
                    </section>

                    <button class="primary-button" type="submit">{{ __('pages.password.send') }}</button>
                </form>

                <a class="forgot-link" href="{{ route('login') }}">{{ __('pages.password.back') }}</a>
            </section>
        </section>
    </section>
</x-auth-layout>
