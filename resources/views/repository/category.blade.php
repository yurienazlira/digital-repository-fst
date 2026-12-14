@extends('layouts.app')

@section('title', __('ui.category_page.title', ['name' => $category->nama]).' — Digital Repository FST UIN Jakarta')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/repository.css') }}">
@endpush

@section('content')

<section class="repo-hero">
    <div class="container">
        <nav class="repo-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">{{ __('ui.nav.home') }}</a>
            <span>/</span>
            <a href="{{ route('repository.categories') }}">{{ __('ui.nav.collections') }}</a>
            <span>/</span>
            <span>{{ $category->nama }}</span>
        </nav>

        <h1>{{ __('ui.category_page.title', ['name' => $category->nama]) }}</h1>

        <p>
            {{ $category->deskripsi ?: __('ui.category_page.description', ['name' => $category->nama]) }}
            &middot; {{ __('ui.repository.documents_count', ['count' => number_format($documents->total(), 0, ',', '.')]) }}
        </p>

        <form class="repo-hero-search" method="GET" action="{{ route('repository.category', $category) }}">
            <input
                type="text"
                name="q"
                value="{{ $filters['q'] }}"
                placeholder="{{ __('ui.category_page.search_placeholder', ['name' => $category->nama]) }}"
                aria-label="{{ __('ui.repository.search_placeholder') }}"
            >

            @if ($filters['prodi'] !== '')
                <input type="hidden" name="prodi" value="{{ $filters['prodi'] }}">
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
                    'action' => route('repository.category', $category),
                    'showCategory' => false,
                    'showProdi' => true,
                ])
            </aside>

            <div class="repo-main">
                <div class="repo-results-head">
                    <div>
                        <h2>{{ __('ui.category_page.documents_title', ['name' => $category->nama]) }}</h2>
                        <p>{{ __('ui.repository.results_description') }}</p>
                    </div>

                    <span class="repo-result-count">
                        {{ __('ui.repository.documents_count', ['count' => number_format($documents->total(), 0, ',', '.')]) }}
                    </span>
                </div>

                @if ($documents->isEmpty())
                    <div class="repo-empty">
                        <div class="repo-empty-icon">📄</div>
                        <h3>{{ __('ui.category_page.empty_title') }}</h3>
                        <p>{{ __('ui.category_page.empty_description') }}</p>
                        <a href="{{ route('repository.category', $category) }}" class="repo-btn repo-btn-primary">
                            {{ __('ui.category_page.reset_filter') }}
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
