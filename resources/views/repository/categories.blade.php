@extends('layouts.app')

@section('title', __('ui.categories.title').' — Digital Repository FST UIN Jakarta')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/repository.css') }}">
@endpush

@section('content')

@php
    $categoryIcons = [
        'jurnal' => '📰',
        'skripsi' => '🎓',
        'penelitian' => '🔬',
        'artikel' => '📝',
        'laporan' => '📋',
    ];
@endphp

<section class="repo-hero">
    <div class="container">
        <nav class="repo-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">{{ __('ui.nav.home') }}</a>
            <span>/</span>
            <span>{{ __('ui.nav.collections') }}</span>
        </nav>

        <h1>{{ __('ui.categories.title') }}</h1>

        <p>
            {{ __('ui.categories.description') }}
        </p>
    </div>
</section>

<section class="repo-page">
    <div class="container">
        <div class="repo-results-head">
            <div>
                <h2>{{ __('ui.categories.all_title') }}</h2>
                <p>{{ __('ui.categories.total', ['count' => number_format($totalDocuments, 0, ',', '.')]) }}</p>
            </div>
        </div>

        @if ($categories->isEmpty())
            <div class="repo-empty">
                <div class="repo-empty-icon">📂</div>
                <h3>{{ __('ui.categories.empty_title') }}</h3>
                <p>{{ __('ui.categories.empty_description') }}</p>
            </div>
        @else
            <div class="repo-collection-grid">
                @foreach ($categories as $category)
                    <a href="{{ route('repository.category', $category) }}"
                       class="repo-collection-card">
                        <span class="repo-collection-icon">
                            {{ $categoryIcons[$category->slug] ?? '📄' }}
                        </span>

                        <span class="repo-collection-body">
                            <strong>{{ $category->nama }}</strong>
                            <span>{{ $category->deskripsi ?: $category->nama }}</span>
                            <em>{{ __('ui.home.documents_count', ['count' => number_format($category->approved_documents_count, 0, ',', '.')]) }}</em>
                        </span>

                        <span class="repo-collection-arrow">→</span>
                    </a>
                @endforeach
            </div>
        @endif

        <div class="repo-center-action">
            <a href="{{ route('repository.program-studi.index') }}" class="repo-btn repo-btn-light">
                {{ __('ui.categories.explore_program_studis') }}
            </a>
        </div>
    </div>
</section>

@endsection
