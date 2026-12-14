@extends('layouts.panel')

@section('title', $title . ' — Digital Repository FST UIN Jakarta')

@section('content')
    <section class="panel-hero panel-hero-{{ $accent }}">
        <div class="panel-hero-copy">
            <span class="panel-eyebrow">{{ $eyebrow }}</span>
            <h1>{{ $title }}</h1>
            <p>{{ $description }}</p>
        </div>
        <div class="panel-hero-icon" aria-hidden="true">{{ $accent === 'dosen' ? '🎓' : '📘' }}</div>
    </section>

    @include('partials.alerts')

    <div class="stat-grid">
        <div class="stat-card">
            <span class="stat-label">{{ __('ui.dashboard.my_documents') }}</span>
            <span class="stat-value">{{ number_format($myDocuments, 0, ',', '.') }}</span>
            <span class="stat-hint">{{ __('ui.dashboard.my_documents_hint') }}</span>
        </div>

        <div class="stat-card">
            <span class="stat-label">{{ __('ui.dashboard.program_studi') }}</span>
            <span class="stat-value stat-value-sm">
                {{ $user->programStudi?->singkatan ?? $user->programStudi?->nama ?? '—' }}
            </span>
            <span class="stat-hint">{{ __('ui.dashboard.unit_hint') }}</span>
        </div>

        <div class="stat-card">
            <span class="stat-label">{{ __('ui.dashboard.nim_nip') }}</span>
            <span class="stat-value stat-value-sm">{{ $user->nim_nip ?? '—' }}</span>
            <span class="stat-hint">{{ __('ui.dashboard.nim_nip_hint') }}</span>
        </div>

        <div class="stat-card">
            <span class="stat-label">{{ __('ui.dashboard.account_status') }}</span>
            <span class="stat-value stat-value-sm">{{ __('ui.dashboard.active') }}</span>
            <span class="stat-hint">{{ __('ui.dashboard.session_hint') }}</span>
        </div>
    </div>

    <section class="panel-section">
        <div class="panel-card">
            <h2 class="panel-section-title">{{ __('ui.dashboard.what_can_do') }}</h2>
            <p class="panel-section-sub">
                {{ __('ui.dashboard.what_can_do_description') }}
            </p>

            <ul class="feature-list">
                <li>{{ __('ui.dashboard.feature_1') }}</li>
                <li>{{ __('ui.dashboard.feature_2') }}</li>
                <li>{{ __('ui.dashboard.feature_3') }}</li>
            </ul>

            <p class="muted-note">
                {{ __('ui.dashboard.muted_note') }}
            </p>

            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:1rem;">
                @if ($user->isDosen() || $user->isMahasiswa())
                    <a href="{{ route('documents.create') }}" class="btn-secondary">
                        {{ __('ui.dashboard.upload_document') }}
                    </a>
                @endif

                <a href="{{ route('documents.index') }}" class="btn-secondary">
                    {{ $user->isAdmin() ? __('ui.nav.manage_documents') : __('ui.dashboard.my_documents') }}
                </a>

                <a href="{{ route('dashboard') }}" class="btn-secondary">← {{ __('ui.dashboard.back_dashboard') }}</a>
            </div>
        </div>
    </section>
@endsection
