@extends('layouts.panel')

@section('title', __('ui.history.page_title'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/library.css') }}">
@endpush

@section('content')
    <div class="library-page">

        <section class="panel-hero">
            <div class="panel-hero-copy">
                <span class="panel-eyebrow">{{ __('ui.nav.history') }}</span>
                <h1>{{ __('ui.history.title') }}</h1>
                <p>{{ __('ui.history.description') }}</p>
            </div>
            <div class="panel-hero-icon" aria-hidden="true">🕘</div>
        </section>

        @include('partials.alerts')

        <div class="library-toolbar">
            <span class="library-count">{{ __('ui.history.count', ['count' => $documents->total()]) }}</span>
            <a href="{{ route('repository.index') }}" class="documents-btn documents-btn-light">
                {{ __('ui.history.explore') }}
            </a>
        </div>

        @if ($documents->isEmpty())
            <div class="library-empty">
                <div class="library-empty-icon" aria-hidden="true">🕘</div>
                <h2>{{ __('ui.history.empty_title') }}</h2>
                <p>{{ __('ui.history.empty_description') }}</p>
                <a href="{{ route('repository.index') }}" class="documents-btn">
                    {{ __('ui.history.explore') }}
                </a>
            </div>
        @else
            <ul class="history-list">
                @foreach ($documents as $document)
                    <li class="history-item">
                        <div class="history-main">
                            <span class="history-badge">
                                {{ $document->category?->nama ?? __('ui.common.document') }}
                            </span>
                            <h3 class="history-title">
                                <a href="{{ route('repository.show', $document) }}">
                                    {{ $document->judul }}
                                </a>
                            </h3>
                            <div class="history-meta">
                                <span>
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    {{ $document->authors->pluck('nama')->filter()->implode(', ') ?: __('ui.repository.author_unknown') }}
                                </span>
                                @if ($document->programStudi)
                                    <span>🏛 {{ $document->programStudi->singkatan ?? $document->programStudi->nama }}</span>
                                @endif
                                @if ($document->last_viewed_at)
                                    <span>🕘 {{ __('ui.history.last_viewed') }}: {{ \Illuminate\Support\Carbon::parse($document->last_viewed_at)->translatedFormat('d M Y, H:i') }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="history-actions">
                            @include('partials.bookmark-button', ['document' => $document])
                            <a href="{{ route('repository.show', $document) }}" class="documents-btn">
                                {{ __('ui.history.open') }}
                            </a>
                        </div>
                    </li>
                @endforeach
            </ul>

            @include('partials.pagination', ['paginator' => $documents])
        @endif

    </div>
@endsection
