<x-auth-layout :title="__('messages.register')">
    <section class="auth-card-shell" aria-label="{{ __('messages.create_account') }}">
        <section class="auth-card-visual" aria-hidden="true">
            <section class="auth-card-visual__inner">
                <p class="auth-card-kicker">{{ __('messages.new_journey') }}</p>
                <h1 class="auth-card-visual__title">{{ __('messages.register_visual_title') }}</h1>
                <p class="auth-card-visual__line"></p>
                <p class="auth-card-visual__text">
                    {{ __('messages.register_visual_text') }}
                </p>

                <section class="auth-panel-note">
                    <svg class="auth-panel-note__icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 12C14.7614 12 17 9.76142 17 7C17 4.23858 14.7614 2 12 2C9.23858 2 7 4.23858 7 7C7 9.76142 9.23858 12 12 12Z" fill="currentColor"/>
                        <path d="M4 20.5C4 17.4624 6.46243 15 9.5 15H14.5C17.5376 15 20 17.4624 20 20.5V21H4V20.5Z" fill="currentColor"/>
                    </svg>
                    <section class="auth-panel-note__copy">
                        <span class="auth-panel-note__eyebrow">{{ __('messages.white_glove_support') }}</span>
                        <span class="auth-panel-note__text">{{ __('messages.curators_shape_detail') }}</span>
                    </section>
                </section>
            </section>
        </section>

        <section class="auth-card-panel">
            <section class="auth-card-panel__inner">
                <nav class="auth-tabs" aria-label="Authentication">
                    <a class="auth-tab" href="{{ route('login') }}">{{ __('messages.sign_in') }}</a>
                    <a class="auth-tab is-active" href="{{ route('register') }}">{{ __('messages.create_account') }}</a>
                </nav>

                <header class="auth-copy">
                    <h2 class="auth-title">{{ __('messages.register_title') }}</h2>
                    <p class="auth-subtitle">
                        {{ __('messages.register_subtitle') }}
                    </p>
                </header>

                <form class="auth-form" action="{{ route('register.store') }}" method="post">
                    @csrf
                    <section class="field-group">
                        <label class="field-label" for="full-name">{{ __('messages.full_name') }}</label>
                        <input class="field-input @error('name') field-input--error @enderror" id="full-name" name="name" type="text" value="{{ old('name') }}" placeholder="{{ __('messages.full_name_placeholder') }}" required autocomplete="name">
                        @error('name')
                            <span class="auth-alert" role="alert">
                                <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
                                <span>{{ $message }}</span>
                            </span>
                        @enderror
                    </section>

                    <section class="field-group">
                        <label class="field-label" for="register-email">{{ __('messages.email_address') }}</label>
                        <input class="field-input @error('email') field-input--error @enderror" id="register-email" name="email" type="email" value="{{ old('email') }}" placeholder="explorer@kmexplorer.com" required autocomplete="email">
                        @error('email')
                            <span class="auth-alert" role="alert">
                                <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
                                <span>{{ $message }}</span>
                            </span>
                        @enderror
                    </section>

                    <section class="field-group">
                        <label class="field-label" for="register-password">{{ __('messages.create_password') }}</label>
                        <input class="field-input @error('password') field-input--error @enderror" id="register-password" name="password" type="password" placeholder="{{ __('messages.create_password_placeholder') }}" required autocomplete="new-password">
                        @error('password')
                            <span class="auth-alert" role="alert">
                                <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
                                <span>{{ $message }}</span>
                            </span>
                        @enderror
                    </section>

                    <section class="field-group">
                        <label class="field-label" for="confirm-password">{{ __('messages.confirm_password') }}</label>
                        <input class="field-input" id="confirm-password" name="password_confirmation" type="password" placeholder="{{ __('messages.confirm_password_placeholder') }}" required autocomplete="new-password">
                    </section>

                    <label class="checkbox-row" for="updates">
                        <input id="updates" name="updates" type="checkbox">
                        <span class="checkbox-text">{{ __('messages.send_updates') }}</span>
                    </label>

                    <button class="primary-button" type="submit">{{ __('messages.create_account') }}</button>
                </form>
            </section>
        </section>
    </section>
</x-auth-layout>
