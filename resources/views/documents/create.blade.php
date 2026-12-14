@extends('layouts.panel')

@section('title', __('ui.documents.upload_page_title'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/documents.css') }}">
    @include('documents.partials.form-styles')
@endpush

@section('content')

    <div class="documents-page">

        <section class="documents-heading">
            <div>
                <span class="documents-eyebrow">Digital Repository</span>
                <h1>{{ __('ui.documents.upload_title') }}</h1>
                <p>
                    {{ __('ui.documents.upload_description') }}
                </p>
            </div>

            <a
                href="{{ route('documents.index') }}"
                class="documents-btn documents-btn-light"
            >
                {{ __('ui.documents.back_to_list') }}
            </a>
        </section>

        @include('partials.alerts')

        @include('documents.partials.form', [
            'document' => null,
            'isEdit' => false,
            'formAction' => route('documents.store'),
            'formMethod' => 'POST',
            'submitLabel' => __('ui.documents.submit'),
            'cancelLabel' => __('ui.documents.cancel'),
            'cancelUrl' => route('documents.index'),
            'categories' => $categories,
            'programStudis' => $programStudis,
        ])

    </div>

@endsection

@push('scripts')
    @include('documents.partials.author-scripts')
@endpush
