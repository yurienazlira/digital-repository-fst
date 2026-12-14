@extends('layouts.panel')

@section('title', __('ui.dashboard.admin_title').' - Digital Repository FST UIN Jakarta')

@section('content')
    <section class="panel-hero panel-hero-admin">
        <div class="panel-hero-copy">
            <span class="panel-eyebrow">{{ __('ui.dashboard.administration') }}</span>
            <h1>{{ __('ui.dashboard.admin_title') }}</h1>
            <p>{{ __('ui.dashboard.admin_description') }}</p>
        </div>
        <div class="panel-hero-icon" aria-hidden="true">&#128737;</div>
    </section>

    @include('partials.alerts')

    <div class="stat-grid">
        <div class="stat-card">
            <span class="stat-label">{{ __('ui.dashboard.total_users') }}</span>
            <span class="stat-value">{{ number_format($stats['users'], 0, ',', '.') }}</span>
            <span class="stat-hint">{{ __('ui.dashboard.total_users_hint') }}</span>
        </div>

        <div class="stat-card">
            <span class="stat-label">{{ __('ui.dashboard.total_documents') }}</span>
            <span class="stat-value">{{ number_format($stats['documents'], 0, ',', '.') }}</span>
            <span class="stat-hint">{{ __('ui.dashboard.total_documents_hint') }}</span>
        </div>

        <div class="stat-card">
            <span class="stat-label">{{ __('ui.dashboard.pending_count') }}</span>
            <span class="stat-value">{{ number_format($stats['pending'], 0, ',', '.') }}</span>
            <span class="stat-hint">{{ __('ui.dashboard.pending_hint') }}</span>
        </div>

        <div class="stat-card">
            <span class="stat-label">{{ __('ui.dashboard.categories') }}</span>
            <span class="stat-value">{{ number_format($stats['categories'], 0, ',', '.') }}</span>
            <span class="stat-hint">{{ __('ui.dashboard.categories_hint') }}</span>
        </div>
    </div>

    <section class="panel-section">
        <div class="panel-section-head">
            <div>
                <h2 class="panel-section-title">{{ __('ui.dashboard.admin_menu') }}</h2>
                <p class="panel-section-sub">
                    {{ __('ui.dashboard.admin_menu_hint') }}
                </p>
            </div>
        </div>

        <div class="quick-grid">

            {{-- Moderasi Dokumen --}}
            <a href="{{ route('admin.documents.moderation.index') }}"
               class="quick-card">

                <span class="quick-icon" aria-hidden="true">
                    &#128221;
                </span>

                <span class="quick-title">
                    {{ __('ui.dashboard.moderation') }}
                </span>

                <span class="quick-desc">
                    {{ __('ui.dashboard.moderation_description') }}
                </span>

            </a>

            {{-- Kelola Pengguna --}}
            <a href="{{ route('admin.users.index') }}"
               class="quick-card">

                <span class="quick-icon" aria-hidden="true">
                    &#128101;
                </span>

                <span class="quick-title">
                    {{ __('ui.dashboard.users_menu') }}
                </span>

                <span class="quick-desc">
                    {{ __('ui.dashboard.users_description') }}
                </span>

            </a>

            {{-- Kategori dan Program Studi --}}
            <div class="quick-card is-disabled" aria-disabled="true">

                <span class="quick-icon" aria-hidden="true">
                    &#128193;
                </span>

                <span class="quick-title">
                    {{ __('ui.dashboard.reference') }}
                    <span class="quick-tag">{{ __('ui.dashboard.coming_soon') }}</span>
                </span>

                <span class="quick-desc">
                    {{ __('ui.dashboard.reference_description') }}
                </span>

            </div>

            {{-- Pengumuman --}}
            <div class="quick-card is-disabled" aria-disabled="true">

                <span class="quick-icon" aria-hidden="true">
                    &#128226;
                </span>

                <span class="quick-title">
                    {{ __('ui.dashboard.announcements') }}
                    <span class="quick-tag">{{ __('ui.dashboard.coming_soon') }}</span>
                </span>

                <span class="quick-desc">
                    {{ __('ui.dashboard.announcements_description') }}
                </span>

            </div>

        </div>
    </section>

    {{-- Ringkasan Referensi --}}
    <section class="panel-section">
        <div class="panel-card">

            <h2 class="panel-section-title">
                {{ __('ui.dashboard.reference_summary') }}
            </h2>

            <p class="panel-section-sub">
                {{ __('ui.dashboard.reference_summary_hint') }}
            </p>

            <div class="info-list">

                <div class="info-row">
                    <span>{{ __('ui.common.program_studi') }}</span>
                    <strong>
                        {{ __('ui.dashboard.program_studi_count', ['count' => number_format($stats['programStudi'], 0, ',', '.')]) }}
                    </strong>
                </div>

                <div class="info-row">
                    <span>{{ __('ui.dashboard.categories') }}</span>
                    <strong>
                        {{ __('ui.dashboard.category_count', ['count' => number_format($stats['categories'], 0, ',', '.')]) }}
                    </strong>
                </div>

            </div>

        </div>
    </section>
@endsection
