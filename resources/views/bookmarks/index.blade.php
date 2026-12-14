@extends('layouts.panel')

@section('title', __('ui.bookmarks.page_title'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/repository.css') }}">
    <link rel="stylesheet" href="{{ asset('css/library.css') }}">
@endpush

@section('content')
    <div class="library-page">

        <section class="panel-hero">
            <div class="panel-hero-copy">
                <span class="panel-eyebrow">{{ __('ui.nav.favorites') }}</span>
                <h1>{{ __('ui.bookmarks.title') }}</h1>
                <p>{{ __('ui.bookmarks.description') }}</p>
            </div>
            <div class="panel-hero-icon" aria-hidden="true">★</div>
        </section>

        @include('partials.alerts')

        <div class="library-toolbar">
            <span class="library-count">{{ __('ui.bookmarks.count', ['count' => $documents->total()]) }}</span>
            <a href="{{ route('repository.index') }}" class="documents-btn documents-btn-light">
                {{ __('ui.bookmarks.explore') }}
            </a>
        </div>

        @if ($documents->isEmpty())
            <div class="library-empty">
                <div class="library-empty-icon" aria-hidden="true">☆</div>
                <h2>{{ __('ui.bookmarks.empty_title') }}</h2>
                <p>{{ __('ui.bookmarks.empty_description') }}</p>
                <a href="{{ route('repository.index') }}" class="documents-btn">
                    {{ __('ui.bookmarks.explore') }}
                </a>
            </div>
        @else
            <div class="docs-grid">
                @foreach ($documents as $document)
                    @include('repository.partials.document-card', ['document' => $document])
                @endforeach
            </div>

            @include('partials.pagination', ['paginator' => $documents])
        @endif

    </div>
@endsection
