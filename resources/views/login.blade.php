<x-auth-layout :title="__('messages.sign_in')">
    <section class="auth-card-shell" aria-label="{{ __('messages.sign_in') }}">
        <section class="auth-card-visual" aria-hidden="true">
            <section class="auth-card-visual__inner">
                <p class="auth-card-kicker">{{ __('messages.private_access') }}</p>
                <h1 class="auth-card-visual__title">{{ __('messages.login_visual_title') }}</h1>
                <p class="auth-card-visual__line"></p>
                <p class="auth-card-visual__text">
                    {{ __('messages.login_visual_text') }}
                </p>

                <section class="auth-panel-note">
                    <svg class="auth-panel-note__icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 12C14.7614 12 17 9.76142 17 7C17 4.23858 14.7614 2 12 2C9.23858 2 7 4.23858 7 7C7 9.76142 9.23858 12 12 12Z" fill="currentColor"/>
                        <path d="M4 20.5C4 17.4624 6.46243 15 9.5 15H14.5C17.5376 15 20 17.4624 20 20.5V21H4V20.5Z" fill="currentColor"/>
                    </svg>
                    <section class="auth-panel-note__copy">
                        <span class="auth-panel-note__eyebrow">{{ __('messages.need_assistance') }}</span>
                        <span class="auth-panel-note__text">{{ __('messages.chat_with_curators') }}</span>
                    </section>
                </section>
            </section>
        </section>

        <section class="auth-card-panel">
            <section class="auth-card-panel__inner">
                <header class="auth-copy">
                    <h2 class="auth-title">{{ __('messages.welcome_back') }}</h2>
                    <p class="auth-subtitle">
                        {{ __('messages.login_subtitle') }}
                    </p>
                </header>

                <form class="auth-form" action="{{ route('login.store') }}" method="post">
                    @csrf
                    <section class="field-group">
                        <label class="field-label" for="email">{{ __('messages.email_address') }}</label>
                        <input
                            class="field-input @error('email') field-input--error @enderror"
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            placeholder="explorer@kmexplorer.com"
                            autocomplete="email"
                            required
                        >
                        @error('email')
                            <span class="auth-alert" role="alert">
                                <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
                                <span>{{ $message }}</span>
                            </span>
                        @enderror
                    </section>

                    <section class="field-group">
                        <section class="field-topline">
                            <label class="field-label" for="password">{{ __('messages.password_label') }}</label>
                            <a class="forgot-link" href="{{ route('password.request') }}">{{ __('pages.password.forgot') }}</a>
                        </section>
                        <input
                            class="field-input @error('password') field-input--error @enderror"
                            id="password"
                            name="password"
                            type="password"
                            placeholder=".........."
                            autocomplete="current-password"
                            required
                        >
                        @error('password')
                            <span class="auth-alert" role="alert">
                                <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
                                <span>{{ $message }}</span>
                            </span>
                        @enderror
                    </section>

                    <label class="checkbox-row" for="remember">
                        <input id="remember" name="remember" type="checkbox" @checked(old('remember'))>
                        <span class="checkbox-text">{{ __('pages.auth.remember') }}</span>
                    </label>

                    <button class="primary-button" type="submit">{{ __('messages.begin_exploration') }}</button>
                </form>
            </section>
        </section>
    </section>
</x-auth-layout>
