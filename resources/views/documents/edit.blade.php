@extends('layouts.panel')

@section('title', __('ui.documents.edit_page_title'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/documents.css') }}">
    @include('documents.partials.form-styles')
@endpush

@section('content')

    <div class="documents-page">

        <section class="documents-heading">
            <div>
                <span class="documents-eyebrow">Digital Repository</span>

                <h1>{{ __('ui.documents.edit_title') }}</h1>

                <p>
                    {{ __('ui.documents.edit_description') }}
                </p>
            </div>

            <a
                href="{{ route('documents.show', $document) }}"
                class="documents-btn documents-btn-light"
            >
                {{ __('ui.documents.back_to_detail') }}
            </a>
        </section>

        @include('partials.alerts')

        {{-- NOTIFIKASI DOKUMEN DITOLAK --}}
        @if ($document->status === 'rejected')

            <div class="alert alert-danger" role="alert">

                <strong>{{ __('ui.documents.rejected_notice') }}</strong>

                @if (filled($document->rejected_reason))
                    <p>
                        {{ __('ui.documents.reason_label', ['reason' => $document->rejected_reason]) }}
                    </p>
                @endif

                <p>
                    {{ __('ui.documents.rejected_help') }}
                </p>

            </div>

        @endif

        {{-- FORM EDIT DOKUMEN --}}
        @include('documents.partials.form', [
            'document' => $document,
            'isEdit' => true,
            'formAction' => route('documents.update', $document),
            'formMethod' => 'PUT',
            'submitLabel' => __('ui.documents.save_changes'),
            'cancelLabel' => __('ui.documents.back'),
            'cancelUrl' => route('documents.show', $document),
            'categories' => $categories,
            'programStudis' => $programStudis,
        ])

    </div>

@endsection

@push('scripts')
    @include('documents.partials.author-scripts')
@endpush
