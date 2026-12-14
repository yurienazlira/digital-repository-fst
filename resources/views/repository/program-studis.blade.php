@extends('layouts.app')

@section('title', __('ui.program_studis.title').' — Digital Repository FST UIN Jakarta')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/repository.css') }}">
@endpush

@section('content')

<section class="repo-hero">
    <div class="container">
        <nav class="repo-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">{{ __('ui.nav.home') }}</a>
            <span>/</span>
            <span>{{ __('ui.common.program_studi') }}</span>
        </nav>

        <h1>{{ __('ui.program_studis.title') }}</h1>

        <p>
            {{ __('ui.program_studis.description') }}
        </p>
    </div>
</section>

<section class="repo-page">
    <div class="container">
        <div class="repo-results-head">
            <div>
                <h2>{{ __('ui.program_studis.all_title') }}</h2>
                <p>{{ __('ui.program_studis.total', ['count' => number_format($totalDocuments, 0, ',', '.')]) }}</p>
            </div>
        </div>

        @if ($programStudis->isEmpty())
            <div class="repo-empty">
                <div class="repo-empty-icon">🏫</div>
                <h3>{{ __('ui.program_studis.empty_title') }}</h3>
                <p>{{ __('ui.program_studis.empty_description') }}</p>
            </div>
        @else
            <div class="repo-collection-grid">
                @foreach ($programStudis as $programStudi)
                    <a href="{{ route('repository.program-studi.show', $programStudi) }}"
                       class="repo-collection-card">
                        <span class="repo-collection-icon">🏛️</span>

                        <span class="repo-collection-body">
                            <strong>{{ $programStudi->nama }}</strong>
                            <span>
                                {{ $programStudi->jenjang }}
                                @if ($programStudi->singkatan)
                                    &middot; {{ $programStudi->singkatan }}
                                @endif
                            </span>
                            <em>{{ __('ui.home.documents_count', ['count' => number_format($programStudi->approved_documents_count, 0, ',', '.')]) }}</em>
                        </span>

                        <span class="repo-collection-arrow">→</span>
                    </a>
                @endforeach
            </div>
        @endif

        <div class="repo-center-action">
            <a href="{{ route('repository.categories') }}" class="repo-btn repo-btn-light">
                {{ __('ui.program_studis.explore_collections') }}
            </a>
        </div>
    </div>
</section>

@endsection
