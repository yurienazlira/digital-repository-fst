@extends('layouts.app')

@section('title', __('ui.repository.title').' — Digital Repository FST UIN Jakarta')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/repository.css') }}">
@endpush

@section('content')

<section class="repo-hero">
    <div class="container">
        <nav class="repo-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">{{ __('ui.nav.home') }}</a>
            <span>/</span>
            <span>Repository</span>
        </nav>

        <h1>{{ __('ui.repository.title') }}</h1>

        <p>
            {{ __('ui.repository.description') }}
        </p>

        <form class="repo-hero-search" method="GET" action="{{ route('repository.index') }}">
            <input
                type="text"
                name="q"
                value="{{ $filters['q'] }}"
                placeholder="{{ __('ui.repository.search_placeholder') }}"
                aria-label="{{ __('ui.repository.search_placeholder') }}"
            >

            @if ($filters['category'] !== '')
                <input type="hidden" name="category" value="{{ $filters['category'] }}">
            @endif

            @if ($filters['prodi'] !== '')
                <input type="hidden" name="prodi" value="{{ $filters['prodi'] }}">
            @endif

            @if ($filters['tahun'] !== null)
                <input type="hidden" name="tahun" value="{{ $filters['tahun'] }}">
            @endif

            <button type="submit">{{ __('ui.repository.search_button') }}</button>
        </form>
    </div>
</section>

<section class="repo-page">
    <div class="container">
        <div class="repo-layout">

            <aside class="repo-sidebar" aria-label="{{ __('ui.repository.filter_title') }}">
                <h2 class="repo-sidebar-title">{{ __('ui.repository.filter_title') }}</h2>

                @include('repository.partials.filters', [
                    'action' => route('repository.index'),
                    'showCategory' => true,
                    'showProdi' => true,
                ])
            </aside>

            <div class="repo-main">
                <div class="repo-results-head">
                    <div>
                        <h2>
                            @if ($filters['q'] !== '')
                                {{ __('ui.repository.results_for', ['query' => $filters['q']]) }}
                            @else
                                {{ __('ui.repository.all_documents') }}
                            @endif
                        </h2>

                        <p>{{ __('ui.repository.results_description') }}</p>
                    </div>

                    <span class="repo-result-count">
                        {{ __('ui.repository.documents_count', ['count' => number_format($documents->total(), 0, ',', '.')]) }}
                    </span>
                </div>

                @if ($documents->isEmpty())
                    <div class="repo-empty">
                        <div class="repo-empty-icon">🔍</div>
                        <h3>{{ __('ui.repository.empty_title') }}</h3>
                        <p>
                            {{ __('ui.repository.empty_description') }}
                        </p>
                        <a href="{{ route('repository.index') }}" class="repo-btn repo-btn-primary">
                            {{ __('ui.repository.view_all_documents') }}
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
