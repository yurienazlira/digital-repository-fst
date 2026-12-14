@extends('layouts.app')

@section('title', $programStudi->nama.' — Digital Repository FST UIN Jakarta')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/repository.css') }}">
@endpush

@section('content')

<section class="repo-hero">
    <div class="container">
        <nav class="repo-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">{{ __('ui.nav.home') }}</a>
            <span>/</span>
            <a href="{{ route('repository.program-studi.index') }}">{{ __('ui.common.program_studi') }}</a>
            <span>/</span>
            <span>{{ $programStudi->nama }}</span>
        </nav>

        <h1>{{ $programStudi->nama }}</h1>

        <p>
            {{ $programStudi->deskripsi ?: __('ui.program_studi_page.description', ['name' => $programStudi->nama]) }}
            &middot; {{ __('ui.repository.documents_count', ['count' => number_format($documents->total(), 0, ',', '.')]) }}
        </p>

        <form class="repo-hero-search" method="GET" action="{{ route('repository.program-studi.show', $programStudi) }}">
            <input
                type="text"
                name="q"
                value="{{ $filters['q'] }}"
                placeholder="{{ __('ui.program_studi_page.search_placeholder', ['name' => $programStudi->nama]) }}"
                aria-label="{{ __('ui.repository.search_placeholder') }}"
            >

            @if ($filters['category'] !== '')
                <input type="hidden" name="category" value="{{ $filters['category'] }}">
            @endif

            @if ($filters['tahun'] !== null)
                <input type="hidden" name="tahun" value="{{ $filters['tahun'] }}">
            @endif

            <button type="submit">{{ __('ui.common.search') }}</button>
        </form>
    </div>
</section>

<section class="repo-page">
    <div class="container">
        <div class="repo-layout">

            <aside class="repo-sidebar" aria-label="{{ __('ui.repository.filter_title') }}">
                <h2 class="repo-sidebar-title">{{ __('ui.repository.filter_title') }}</h2>

                @include('repository.partials.filters', [
                    'action' => route('repository.program-studi.show', $programStudi),
                    'showCategory' => true,
                    'showProdi' => false,
                ])
            </aside>

            <div class="repo-main">
                <div class="repo-results-head">
                    <div>
                        <h2>{{ __('ui.program_studi_page.documents_title', ['name' => $programStudi->nama]) }}</h2>
                        <p>{{ __('ui.repository.results_description') }}</p>
                    </div>

                    <span class="repo-result-count">
                        {{ __('ui.repository.documents_count', ['count' => number_format($documents->total(), 0, ',', '.')]) }}
                    </span>
                </div>

                @if ($documents->isEmpty())
                    <div class="repo-empty">
                        <div class="repo-empty-icon">📄</div>
                        <h3>{{ __('ui.program_studi_page.empty_title') }}</h3>
                        <p>{{ __('ui.program_studi_page.empty_description') }}</p>
                        <a href="{{ route('repository.program-studi.show', $programStudi) }}" class="repo-btn repo-btn-primary">
                            {{ __('ui.program_studi_page.reset_filter') }}
                        </a>
                    </div>
                @else
                    <div class="docs-grid">
                        @foreach ($documents as $document)
                            @include('repository.partials.document-card', ['document' => $document])
                        @endforeach
                    </div>

                    <div class="repo-pagination-wrap">
                        {{ $documents->links('partials.pagination') }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</section>

@endsection
