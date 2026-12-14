@extends('layouts.app')

@section('title', $document->judul.' — Digital Repository FST UIN Jakarta')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/repository.css') }}">
@endpush

@section('content')

@php
    $keywords = collect(preg_split('/[,;]+/', (string) $document->kata_kunci))
        ->map(fn (string $keyword): string => trim($keyword))
        ->filter()
        ->values();

    $fileSize = $document->file_size
        ? number_format($document->file_size / 1024, 2, ',', '.').' KB'
        : '-';
@endphp

<section class="repo-hero repo-hero--compact">
    <div class="container">
        <nav class="repo-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">{{ __('ui.nav.home') }}</a>
            <span>/</span>
            <a href="{{ route('repository.index') }}">Repository</a>
            <span>/</span>
            <span>{{ \Illuminate\Support\Str::limit($document->judul, 60) }}</span>
        </nav>

        <span class="repo-chip">
            {{ $document->category?->nama ?? __('ui.common.document') }}
        </span>

        <h1>{{ $document->judul }}</h1>

        <p>
            {{ $document->programStudi?->nama ?? __('ui.repository.author_unknown') }}
            &middot; {{ $document->tahun_terbit }}
            &middot; {{ __('ui.document.views_count', ['count' => $document->view_count]) }}
            &middot; {{ __('ui.document.downloads_count', ['count' => $document->download_count]) }}
        </p>

        <div class="repo-hero-actions" style="margin-top:1.1rem;">
            @include('partials.bookmark-button', ['document' => $document, 'bookmarkVariant' => 'full'])
        </div>
    </div>
</section>

<section class="repo-page">
    <div class="container">
        <div class="repo-detail-layout">

            <div class="repo-detail-main">
                <article class="repo-panel">
                    <h2 class="repo-panel-title">{{ __('ui.document.abstract') }}</h2>

                    <p class="repo-abstract">
                        {{ $document->abstrak ?: __('ui.document.abstract_empty') }}
                    </p>

                    @if ($keywords->isNotEmpty())
                        <h2 class="repo-panel-title" style="margin-top:2rem;">{{ __('ui.document.keywords') }}</h2>

                        <div class="repo-tags">
                            @foreach ($keywords as $keyword)
                                <a href="{{ route('repository.index', ['q' => $keyword]) }}"
                                   class="repo-tag">
                                    {{ $keyword }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </article>

                <article class="repo-panel">
                    <div class="repo-panel-head">
                        <h2 class="repo-panel-title" style="margin:0;">{{ __('ui.document.preview_title') }}</h2>

                        @if ($fileExists)
                            <div class="repo-detail-actions">
                                <a href="{{ route('repository.preview', $document) }}"
                                   class="repo-btn repo-btn-light"
                                   target="_blank"
                                   rel="noopener noreferrer">
                                    {{ __('ui.document.open_new_tab') }}
                                </a>

                                <a href="{{ route('repository.download', $document) }}"
                                   class="repo-btn repo-btn-primary">
                                    {{ __('ui.document.download_pdf') }}
                                </a>
                            </div>
                        @endif
                    </div>

                    @if ($fileExists)
                        <iframe
                            src="{{ route('repository.preview', $document) }}"
                            class="repo-pdf"
                            title="{{ __('ui.document.preview_title') }} {{ $document->judul }}"
                        ></iframe>
                    @else
                        <div class="repo-warning">
                            {{ __('ui.document.file_missing') }}
                        </div>
                    @endif
                </article>
            </div>

            <aside class="repo-detail-side">
                <div class="repo-panel">
                    <h2 class="repo-panel-title">{{ __('ui.document.detail_title') }}</h2>

                    <dl class="repo-meta-list">
                        <div>
                            <dt>{{ __('ui.document.category') }}</dt>
                            <dd>
                                <a href="{{ $document->category ? route('repository.category', $document->category) : '#' }}">
                                    {{ $document->category?->nama ?? '-' }}
                                </a>
                            </dd>
                        </div>

                        <div>
                            <dt>{{ __('ui.document.program_studi') }}</dt>
                            <dd>
                                @if ($document->programStudi)
                                    <a href="{{ route('repository.program-studi.show', $document->programStudi) }}">
                                        {{ $document->programStudi->nama }}
                                    </a>
                                @else
                                    -
                                @endif
                            </dd>
                        </div>

                        <div>
                            <dt>{{ __('ui.document.year') }}</dt>
                            <dd>{{ $document->tahun_terbit }}</dd>
                        </div>

                        <div>
                            <dt>{{ __('ui.document.language') }}</dt>
                            <dd>{{ ucfirst($document->bahasa) }}</dd>
                        </div>

                        <div>
                            <dt>{{ __('ui.document.pages') }}</dt>
                            <dd>{{ $document->halaman ?? '-' }}</dd>
                        </div>

                        <div>
                            <dt>{{ __('ui.document.publisher') }}</dt>
                            <dd>{{ $document->penerbit ?? '-' }}</dd>
                        </div>

                        <div>
                            <dt>{{ __('ui.document.isbn') }}</dt>
                            <dd>{{ $document->isbn_issn ?? '-' }}</dd>
                        </div>

                        <div>
                            <dt>{{ __('ui.document.volume_number') }}</dt>
                            <dd>{{ $document->volume ?? '-' }} / {{ $document->nomor ?? '-' }}</dd>
                        </div>

                        <div>
                            <dt>{{ __('ui.document.doi') }}</dt>
                            <dd>{{ $document->doi ?? '-' }}</dd>
                        </div>

                        <div>
                            <dt>{{ __('ui.document.file_size') }}</dt>
                            <dd>{{ $fileSize }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="repo-panel">
                    <h2 class="repo-panel-title">{{ __('ui.document.authors') }}</h2>

                    @if ($document->authors->isEmpty())
                        <p class="repo-muted">{{ __('ui.document.authors_empty') }}</p>
                    @else
                        <ol class="repo-author-list">
                            @foreach ($document->authors as $author)
                                <li>
                                    <strong>{{ $author->nama }}</strong>

                                    <span>
                                        {{ ucfirst($author->pivot->peran) }}
                                        @if ($author->programStudi)
                                            &middot; {{ $author->programStudi->singkatan ?? $author->programStudi->nama }}
                                        @endif
                                    </span>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </div>

                <div class="repo-panel">
                    <h2 class="repo-panel-title">{{ __('ui.document.quick_links') }}</h2>

                    <div class="repo-quick-links">
                        <a href="{{ route('repository.index') }}">{{ __('ui.document.all_documents') }}</a>
                        <a href="{{ route('repository.categories') }}">{{ __('ui.document.all_collections') }}</a>
                        <a href="{{ route('repository.program-studi.index') }}">{{ __('ui.document.all_program_studis') }}</a>
                        <a href="{{ route('repository.guide') }}">{{ __('ui.document.guide') }}</a>
                    </div>
                </div>
            </aside>

        </div>

        @if ($relatedDocuments->isNotEmpty())
            <div class="repo-related">
                <div class="repo-results-head">
                    <div>
                        <h2>{{ __('ui.document.related') }}</h2>
                        <p>{{ __('ui.document.related_description') }}</p>
                    </div>
                </div>

                <div class="docs-grid">
                    @foreach ($relatedDocuments as $related)
                        @include('repository.partials.document-card', ['document' => $related])
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

@endsection
