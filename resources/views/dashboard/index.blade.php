@extends('layouts.panel')

@section('title', __('ui.dashboard.title').' — Digital Repository FST UIN Jakarta')

@section('content')
    <section class="panel-hero">
        <div class="panel-hero-copy">
            <span class="panel-eyebrow">{{ __('ui.dashboard.title') }}</span>
            <h1>{{ __('ui.dashboard.welcome', ['name' => $user->name]) }}</h1>
            <p>
                {{ __('ui.dashboard.signed_in_as') }}
                <span class="role-badge role-{{ $user->role }}">{{ ucfirst($user->role) }}</span>
                @if ($user->programStudi)
                    <span class="panel-hero-dot">·</span> {{ $user->programStudi->nama }}
                @endif
            </p>
        </div>
        <div class="panel-hero-icon" aria-hidden="true">📚</div>
    </section>

    @include('partials.alerts')

    @if (isset($announcements) && $announcements->isNotEmpty())
        <section class="panel-section" style="margin-top: 1.5rem; margin-bottom: 1.75rem;">
            <div class="panel-card" style="padding: 1.5rem 1.65rem;">
                <h2 class="panel-section-title" style="margin-bottom: 1rem;">📢 Pengumuman Sivitas Akademika</h2>
                <div style="display: grid; gap: .9rem;">
                    @foreach ($announcements as $ann)
                        <div style="padding: 1rem 1.25rem; border-radius: .75rem; border-left: 4px solid {{ $ann->tipe === 'warning' ? '#d97706' : ($ann->tipe === 'success' ? '#16a34a' : '#1d4ed8') }}; background: #f8fafc;">
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: .75rem; flex-wrap: wrap;">
                                <div style="font-weight: 700; color: #0f172a; font-size: .98rem;">{{ $ann->judul }}</div>
                                <span style="font-size: .75rem; font-weight: 600; padding: .2rem .55rem; border-radius: 999px; background: {{ $ann->tipe === 'warning' ? '#fef3c7' : ($ann->tipe === 'success' ? '#dcfce7' : '#dbeafe') }}; color: {{ $ann->tipe === 'warning' ? '#92400e' : ($ann->tipe === 'success' ? '#166534' : '#1e40af') }};">
                                    {{ ucfirst($ann->tipe) }}
                                </span>
                            </div>
                            <p style="margin: .4rem 0 0; font-size: .92rem; color: #334155; line-height: 1.5;">{{ $ann->konten }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <div class="stat-grid">
        <div class="stat-card">
            <span class="stat-label">{{ __('ui.dashboard.my_documents') }}</span>
            <span class="stat-value">{{ number_format($myDocuments, 0, ',', '.') }}</span>
            <span class="stat-hint">{{ __('ui.dashboard.my_documents_hint') }}</span>
        </div>

        <div class="stat-card">
            <span class="stat-label">{{ __('ui.dashboard.account_role') }}</span>
            <span class="stat-value stat-value-sm">{{ ucfirst($user->role) }}</span>
            <span class="stat-hint">{{ __('ui.dashboard.role_hint') }}</span>
        </div>

        <div class="stat-card">
            <span class="stat-label">{{ __('ui.dashboard.program_studi') }}</span>
            <span class="stat-value stat-value-sm">
                {{ $user->programStudi?->singkatan ?? $user->programStudi?->nama ?? '—' }}
            </span>
            <span class="stat-hint">{{ __('ui.dashboard.unit_hint') }}</span>
        </div>

        <div class="stat-card">
            <span class="stat-label">{{ __('ui.dashboard.account_status') }}</span>
            <span class="stat-value stat-value-sm">{{ __('ui.dashboard.active') }}</span>
            <span class="stat-hint">{{ __('ui.dashboard.session_hint') }}</span>
        </div>
    </div>

    <section class="panel-section">
        <div class="panel-section-head">
            <div>
                <h2 class="panel-section-title">{{ __('ui.dashboard.quick_access') }}</h2>
                <p class="panel-section-sub">{{ __('ui.dashboard.quick_access_hint') }}</p>
            </div>
        </div>

        <div class="quick-grid">
            <a href="{{ route('home') }}" class="quick-card">
                <span class="quick-icon" aria-hidden="true">🏠</span>
                <span class="quick-title">{{ __('ui.dashboard.home_title') }}</span>
                <span class="quick-desc">{{ __('ui.dashboard.home_description') }}</span>
            </a>

            <a href="{{ route('bookmarks.index') }}" class="quick-card">
                <span class="quick-icon" aria-hidden="true">⭐</span>
                <span class="quick-title">{{ __('ui.dashboard.favorites_title') }}</span>
                <span class="quick-desc">{{ __('ui.dashboard.favorites_description') }}</span>
            </a>

            <a href="{{ route('history.index') }}" class="quick-card">
                <span class="quick-icon" aria-hidden="true">🕛</span>
                <span class="quick-title">{{ __('ui.dashboard.history_title') }}</span>
                <span class="quick-desc">{{ __('ui.dashboard.history_description') }}</span>
            </a>

            @if ($user->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="quick-card">
                    <span class="quick-icon" aria-hidden="true">🛡</span>
                    <span class="quick-title">{{ __('ui.dashboard.admin_panel') }}</span>
                    <span class="quick-desc">{{ __('ui.dashboard.admin_panel_description') }}</span>
                </a>
            @endif

            @if ($user->isDosen() || $user->isAdmin())
                <a href="{{ route('dosen.dashboard') }}" class="quick-card">
                    <span class="quick-icon" aria-hidden="true">🎓</span>
                    <span class="quick-title">{{ __('ui.dashboard.lecturer_area') }}</span>
                    <span class="quick-desc">{{ __('ui.dashboard.lecturer_area_description') }}</span>
                </a>
            @endif

            @if ($user->isMahasiswa() || $user->isAdmin())
                <a href="{{ route('mahasiswa.dashboard') }}" class="quick-card">
                    <span class="quick-icon" aria-hidden="true">📘</span>
                    <span class="quick-title">{{ __('ui.dashboard.student_area') }}</span>
                    <span class="quick-desc">{{ __('ui.dashboard.student_area_description') }}</span>
                </a>
            @endif

            @if ($user->isDosen() || $user->isMahasiswa())
                <a href="{{ route('documents.create') }}" class="quick-card">
                    <span class="quick-icon" aria-hidden="true">⬆</span>
                    <span class="quick-title">{{ __('ui.dashboard.upload_title') }}</span>
                    <span class="quick-desc">{{ __('ui.dashboard.upload_description') }}</span>
                </a>
            @elseif ($user->isAdmin())
                <a href="{{ route('documents.index') }}" class="quick-card">
                    <span class="quick-icon" aria-hidden="true">📄</span>
                    <span class="quick-title">{{ __('ui.dashboard.manage_title') }}</span>
                    <span class="quick-desc">{{ __('ui.dashboard.manage_description') }}</span>
                </a>
            @endif
        </div>
    </section>
@endsection