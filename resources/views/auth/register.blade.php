@extends('layouts.auth')

@section('title', __('ui.auth.register_page_title'))

@section('content')
    <div class="auth-card">
        <div class="auth-card-head">
            <span class="auth-eyebrow">{{ __('ui.auth.register_eyebrow') }}</span>
            <h1 class="auth-title">{{ __('ui.auth.register_title') }}</h1>
            <p class="auth-subtitle">
                {{ __('ui.auth.register_subtitle') }}
            </p>
        </div>

        @include('partials.alerts')

        <form method="POST" action="{{ route('register.store') }}" class="auth-form">
            @csrf

            <div class="auth-field">
                <label for="name" class="auth-label">{{ __('ui.auth.full_name') }}</label>
                <div class="auth-input-wrap">
                    <span class="auth-input-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </span>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        class="auth-input @error('name') is-invalid @enderror"
                        placeholder="{{ __('ui.auth.full_name_placeholder') }}"
                        autocomplete="name"
                        required
                        @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                    >
                </div>
                @error('name')
                    <p class="auth-error" id="name-error">{{ $message }}</p>
                @enderror
            </div>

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
                        placeholder="{{ __('ui.auth.email_placeholder') }}"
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

            <div class="auth-field-grid">
                <div class="auth-field">
                    <label for="nim_nip" class="auth-label">{{ __('ui.auth.nim_nip') }}</label>
                    <div class="auth-input-wrap">
                        <span class="auth-input-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="14" rx="2.5"/>
                                <path d="M7 9h4M7 13h6"/>
                            </svg>
                        </span>
                        <input
                            id="nim_nip"
                            type="text"
                            name="nim_nip"
                            value="{{ old('nim_nip') }}"
                            class="auth-input @error('nim_nip') is-invalid @enderror"
                            placeholder="{{ __('ui.auth.nim_nip_placeholder') }}"
                            autocomplete="off"
                            @error('nim_nip') aria-invalid="true" aria-describedby="nim-nip-error" @enderror
                        >
                    </div>
                    @error('nim_nip')
                        <p class="auth-error" id="nim-nip-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="program_studi_id" class="auth-label">{{ __('ui.common.program_studi') }}</label>
                    <div class="auth-input-wrap">
                        <span class="auth-input-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 21h18M5 21V8l7-5 7 5v13"/>
                                <path d="M9 21v-6h6v6"/>
                            </svg>
                        </span>
                        <select
                            id="program_studi_id"
                            name="program_studi_id"
                            class="auth-input @error('program_studi_id') is-invalid @enderror"
                            required
                            @error('program_studi_id') aria-invalid="true" aria-describedby="program-studi-error" @enderror
                        >
                            <option value="">{{ __('ui.auth.program_studi_placeholder') }}</option>
                            @foreach ($programStudis as $programStudi)
                                <option value="{{ $programStudi->id }}" @selected(old('program_studi_id') == $programStudi->id)>
                                    {{ $programStudi->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('program_studi_id')
                        <p class="auth-error" id="program-studi-error">{{ $message }}</p>
                    @enderror
                </div>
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
                        placeholder="{{ __('ui.auth.password_placeholder') }}"
                        autocomplete="new-password"
                        required
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                    >
                </div>
                @error('password')
                    <p class="auth-error" id="password-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="auth-field">
                <label for="password_confirmation" class="auth-label">{{ __('ui.auth.password_confirmation') }}</label>
                <div class="auth-input-wrap">
                    <span class="auth-input-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4.5" y="10" width="15" height="10" rx="2.5"/>
                            <path d="M8 10V7.5a4 4 0 0 1 8 0V10"/>
                            <path d="m9 15 2 2 4-4"/>
                        </svg>
                    </span>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        class="auth-input"
                        placeholder="{{ __('ui.auth.password_confirmation_placeholder') }}"
                        autocomplete="new-password"
                        required
                    >
                </div>
            </div>

            <p class="auth-note auth-note--compact">
                {{ __('ui.auth.guest_only') }}
            </p>

            <button type="submit" class="auth-submit">
                <span>{{ __('ui.auth.register_button') }}</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14"/>
                    <path d="m13 6 6 6-6 6"/>
                </svg>
            </button>
        </form>

        <p class="auth-note">
            {{ __('ui.auth.have_account') }}
            <a href="{{ route('login') }}"><strong>{{ __('ui.auth.login_here') }}</strong></a>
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
