@extends('layouts.auth')

@section('title', __('ui.auth.login_page_title'))

@section('content')
    <div class="auth-card">
        <div class="auth-card-head">
            <span class="auth-eyebrow">{{ __('ui.auth.login_eyebrow') }}</span>
            <h1 class="auth-title">{{ __('ui.auth.login_title') }}</h1>
            <p class="auth-subtitle">
                {{ __('ui.auth.login_subtitle') }}
            </p>
        </div>

        @include('partials.alerts')

        <form method="POST" action="{{ route('login.store') }}" class="auth-form">
            @csrf

            <div class="auth-field">
                <label for="email" class="auth-label">{{ __('ui.auth.email') }}</label>
                <div class="auth-input-wrap">
                    <span class="auth-input-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="5" width="18" height="14" rx="2.5"/>
                            <path d="m3.5 7 8.5 6 8.5-6"/>
                        </svg>
                    </span>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="auth-input @error('email') is-invalid @enderror"
                        placeholder="nama@uinjkt.ac.id"
                        autocomplete="username"
                        inputmode="email"
                        required
                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                    >
                </div>
                @error('email')
                    <p class="auth-error" id="email-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="auth-field">
                <label for="password" class="auth-label">{{ __('ui.auth.password') }}</label>
                <div class="auth-input-wrap">
                    <span class="auth-input-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4.5" y="10" width="15" height="10" rx="2.5"/>
                            <path d="M8 10V7.5a4 4 0 0 1 8 0V10"/>
                            <path d="M12 14v2"/>
                        </svg>
                    </span>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="auth-input @error('password') is-invalid @enderror"
                        placeholder="{{ __('ui.auth.password_login_placeholder') }}"
                        autocomplete="current-password"
                        required
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                    >
                </div>
                @error('password')
                    <p class="auth-error" id="password-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="auth-row">
                <label class="auth-check">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                    <span>{{ __('ui.auth.remember') }}</span>
                </label>

                <span class="auth-secure">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3 5 6v5c0 4.4 3 8.4 7 9.5 4-1.1 7-5.1 7-9.5V6l-7-3Z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                    {{ __('ui.auth.secure') }}
                </span>
            </div>

            <button type="submit" class="auth-submit">
                <span>{{ __('ui.auth.sign_in') }}</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14"/>
                    <path d="m13 6 6 6-6 6"/>
                </svg>
            </button>
        </form>

        <p class="auth-note">
            {{ __('ui.auth.no_account') }}
            <a href="{{ route('register') }}"><strong>{{ __('ui.auth.register_link') }}</strong></a>
        </p>
    </div>

    <a href="{{ route('home') }}" class="auth-back">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M19 12H5"/>
            <path d="m11 18-6-6 6-6"/>
        </svg>
        {{ __('ui.auth.back_home') }}
    </a>
@endsection
