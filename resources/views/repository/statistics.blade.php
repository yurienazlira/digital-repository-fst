@extends('layouts.app')

@section('title', __('ui.statistics.title').' — Digital Repository FST UIN Jakarta')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/repository.css') }}">
@endpush

@section('content')

@php
    $maxCategory = max(1, (int) $categoryStats->max('approved_documents_count'));
    $maxProgramStudi = max(1, (int) $programStudiStats->max('approved_documents_count'));
    $maxYear = max(1, (int) $yearStats->max('total'));
    $maxUploadYear = max(1, (int) $uploadYearStats->max());
    $maxRole = max(1, (int) $usersByRole->max('total'));

    $roleLabels = [
        'admin' => __('ui.common.admin'),
        'dosen' => __('ui.common.lecturer'),
        'mahasiswa' => __('ui.common.student'),
        'staff' => __('ui.common.staff'),
    ];
@endphp

<section class="repo-hero">
    <div class="container">
        <nav class="repo-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">{{ __('ui.nav.home') }}</a>
            <span>/</span>
            <span>{{ __('ui.nav.statistics') }}</span>
        </nav>

        <h1>{{ __('ui.statistics.title') }}</h1>

        <p>{{ __('ui.statistics.description') }}</p>
    </div>
</section>

<section class="repo-page">
    <div class="container">

        <div class="repo-stat-grid">
            <div class="repo-stat-card">
                <span aria-hidden="true">📄</span>
                <strong>{{ number_format($stats['total_documents'], 0, ',', '.') }}</strong>
                <small>{{ __('ui.statistics.total_documents') }}</small>
            </div>

            <div class="repo-stat-card">
                <span aria-hidden="true">📂</span>
                <strong>{{ number_format($stats['total_categories'], 0, ',', '.') }}</strong>
                <small>{{ __('ui.statistics.total_categories') }}</small>
            </div>

            <div class="repo-stat-card">
                <span aria-hidden="true">🏫</span>
                <strong>{{ number_format($stats['total_program_studis'], 0, ',', '.') }}</strong>
                <small>{{ __('ui.statistics.total_program_studis') }}</small>
            </div>

            <div class="repo-stat-card">
                <span aria-hidden="true">👤</span>
                <strong>{{ number_format($stats['total_users'], 0, ',', '.') }}</strong>
                <small>{{ __('ui.statistics.total_users') }}</small>
            </div>

            <div class="repo-stat-card">
                <span aria-hidden="true">👁</span>
                <strong>{{ number_format($stats['total_views'], 0, ',', '.') }}</strong>
                <small>{{ __('ui.statistics.total_views') }}</small>
            </div>

            <div class="repo-stat-card">
                <span aria-hidden="true">⬇️</span>
                <strong>{{ number_format($stats['total_downloads'], 0, ',', '.') }}</strong>
                <small>{{ __('ui.statistics.total_downloads') }}</small>
            </div>
        </div>

        <div class="repo-two-column">

            <div class="repo-panel">
                <h2 class="repo-panel-title">{{ __('ui.statistics.per_category') }}</h2>

                @if ($categoryStats->isEmpty())
                    <p class="repo-muted">{{ __('ui.statistics.no_categories') }}</p>
                @else
                    <div class="repo-bar-list">
                        @foreach ($categoryStats as $category)
                            <div class="repo-bar-item">
                                <div class="repo-bar-head">
                                    <a href="{{ route('repository.category', $category) }}">
                                        {{ $category->nama }}
                                    </a>
                                    <span>{{ $category->approved_documents_count }}</span>
                                </div>
                                <div class="repo-bar-track">
                                    <div class="repo-bar-fill"
                                         style="width: {{ ($category->approved_documents_count / $maxCategory) * 100 }}%">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="repo-panel">
                <h2 class="repo-panel-title">{{ __('ui.statistics.per_year') }}</h2>

                @if ($yearStats->isEmpty())
                    <p class="repo-muted">{{ __('ui.statistics.no_years') }}</p>
                @else
                    <div class="repo-bar-list">
                        @foreach ($yearStats as $year)
                            <div class="repo-bar-item">
                                <div class="repo-bar-head">
                                    <a href="{{ route('repository.index', ['tahun' => $year->tahun_terbit]) }}">
                                        {{ $year->tahun_terbit }}
                                    </a>
                                    <span>{{ $year->total }}</span>
                                </div>
                                <div class="repo-bar-track">
                                    <div class="repo-bar-fill"
                                         style="width: {{ ($year->total / $maxYear) * 100 }}%">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

        <div class="repo-panel" style="margin-top:24px;">
            <h2 class="repo-panel-title">{{ __('ui.statistics.per_program_studi') }}</h2>

            @if ($programStudiStats->isEmpty())
                <p class="repo-muted">{{ __('ui.statistics.no_program_studis') }}</p>
            @else
                <div class="repo-bar-list">
                    @foreach ($programStudiStats as $programStudi)
                        <div class="repo-bar-item">
                            <div class="repo-bar-head">
                                <a href="{{ route('repository.program-studi.show', $programStudi) }}">
                                    {{ $programStudi->nama }}
                                </a>
                                <span>{{ $programStudi->approved_documents_count }}</span>
                            </div>
                            <div class="repo-bar-track">
                                <div class="repo-bar-fill"
                                     style="width: {{ ($programStudi->approved_documents_count / $maxProgramStudi) * 100 }}%">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="repo-two-column">

            <div class="repo-panel">
                <h2 class="repo-panel-title">{{ __('ui.statistics.uploads_by_year') }}</h2>

                @if ($uploadYearStats->isEmpty())
                    <p class="repo-muted">{{ __('ui.statistics.no_years') }}</p>
                @else
                    <div class="repo-bar-list">
                        @foreach ($uploadYearStats as $year => $total)
                            <div class="repo-bar-item">
                                <div class="repo-bar-head">
                                    <span>{{ $year }}</span>
                                    <span>{{ $total }}</span>
                                </div>
                                <div class="repo-bar-track">
                                    <div class="repo-bar-fill"
                                         style="width: {{ ($total / $maxUploadYear) * 100 }}%">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="repo-panel">
                <h2 class="repo-panel-title">{{ __('ui.statistics.users_by_role') }}</h2>

                @if ($usersByRole->isEmpty())
                    <p class="repo-muted">{{ __('ui.statistics.no_roles') }}</p>
                @else
                    <div class="repo-bar-list">
                        @foreach ($usersByRole as $role)
                            <div class="repo-bar-item">
                                <div class="repo-bar-head">
                                    <span>{{ $roleLabels[$role->role] ?? ucfirst($role->role) }}</span>
                                    <span>{{ $role->total }}</span>
                                </div>
                                <div class="repo-bar-track">
                                    <div class="repo-bar-fill repo-bar-fill--role"
                                         style="width: {{ ($role->total / $maxRole) * 100 }}%">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

        <div class="repo-two-column">

            <div class="repo-panel">
                <h2 class="repo-panel-title">{{ __('ui.statistics.top_viewed') }}</h2>

                @if ($topDocuments->isEmpty())
                    <p class="repo-muted">{{ __('ui.statistics.no_documents') }}</p>
                @else
                    <div class="repo-top-list">
                        @foreach ($topDocuments as $index => $document)
                            <a href="{{ route('repository.show', $document) }}" class="repo-top-item">
                                <span class="repo-top-rank">{{ $index + 1 }}</span>

                                <span class="repo-top-body">
                                    <strong>{{ $document->judul }}</strong>
                                    <span>
                                        {{ $document->category?->nama ?? '-' }}
                                        &middot; {{ $document->tahun_terbit }}
                                    </span>
                                </span>

                                <span class="repo-top-meta">
                                    👁 {{ number_format($document->view_count, 0, ',', '.') }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="repo-panel">
                <h2 class="repo-panel-title">{{ __('ui.statistics.top_downloaded') }}</h2>

                @if ($topDownloaded->isEmpty())
                    <p class="repo-muted">{{ __('ui.statistics.no_documents') }}</p>
                @else
                    <div class="repo-top-list">
                        @foreach ($topDownloaded as $index => $document)
                            <a href="{{ route('repository.show', $document) }}" class="repo-top-item">
                                <span class="repo-top-rank">{{ $index + 1 }}</span>

                                <span class="repo-top-body">
                                    <strong>{{ $document->judul }}</strong>
                                    <span>
                                        {{ $document->category?->nama ?? '-' }}
                                        &middot; {{ $document->tahun_terbit }}
                                    </span>
                                </span>

                                <span class="repo-top-meta">
                                    ⬇️ {{ number_format($document->download_count, 0, ',', '.') }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

    </div>
</section>

@endsection
