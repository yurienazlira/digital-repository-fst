@extends('layouts.panel')

@section('title', __('ui.moderation.detail_page_title'))

@push('styles')
<style>
    .moderation-detail {
        max-width: 1400px;
        margin: 0 auto;
        padding: 42px 5%;
        color: #1a2e5a;
    }

    .moderation-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }

    .moderation-header h1 {
        font-size: 36px;
        margin: 10px 0;
        font-weight: 800;
    }

    .moderation-header p {
        color: #718096;
        margin: 0;
    }

    .moderation-eyebrow {
        color: #bd923c;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-size: 13px;
    }

    .moderation-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 28px;
        margin-bottom: 25px;
        box-shadow: 0 4px 15px rgba(0,0,0,.035);
    }

    .moderation-card h2 {
        font-size: 21px;
        margin: 0 0 22px;
        color: #1a2e5a;
    }

    .moderation-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .moderation-field {
        border-bottom: 1px solid #edf0f5;
        padding-bottom: 14px;
    }

    .moderation-field.full {
        grid-column: 1 / -1;
    }

    .moderation-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #8290a5;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .moderation-value {
        font-size: 15px;
        color: #1a2e5a;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .moderation-status {
        display: inline-block;
        background: #fff3dc;
        color: #a96b12;
        padding: 7px 15px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 700;
    }

    .moderation-preview {
        width: 100%;
        height: 760px;
        border: 1px solid #dce3ed;
        border-radius: 10px;
        background: #f5f7fb;
    }

    .moderation-preview-empty {
        padding: 40px;
        background: #f7f9fc;
        border-radius: 10px;
        text-align: center;
        color: #718096;
    }

    .moderation-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }

    .moderation-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 13px 22px;
        border-radius: 9px;
        border: none;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .moderation-btn-back {
        background: white;
        color: #1a2e5a;
        border: 1px solid #dce3ed;
    }

    .moderation-btn-approve {
        background: #1a2e5a;
        color: white;
        width: 100%;
    }

    .moderation-btn-reject {
        background: #c83e4d;
        color: white;
        width: 100%;
    }

    .moderation-btn:hover {
        opacity: .88;
    }

    .moderation-textarea {
        width: 100%;
        min-height: 130px;
        padding: 13px;
        border: 1px solid #dce3ed;
        border-radius: 9px;
        font-family: inherit;
        font-size: 14px;
        resize: vertical;
        margin: 12px 0;
        box-sizing: border-box;
    }

    .moderation-textarea:focus {
        outline: 2px solid #bd923c;
        border-color: transparent;
    }

    .moderation-note {
        color: #718096;
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 15px;
    }

    .moderation-alert {
        padding: 14px 18px;
        background: #fff8e9;
        border-left: 4px solid #bd923c;
        border-radius: 6px;
        margin-bottom: 22px;
        color: #785c2a;
    }

    .moderation-error {
        color: #c53030;
        font-size: 13px;
        margin-top: 5px;
    }

    @media(max-width: 768px) {
        .moderation-detail {
            padding: 25px 4%;
        }

        .moderation-header h1 {
            font-size: 27px;
        }

        .moderation-grid,
        .moderation-actions {
            grid-template-columns: 1fr;
        }

        .moderation-card {
            padding: 20px;
        }

        .moderation-preview {
            height: 550px;
        }
    }
</style>
@endpush

@section('content')

<div class="moderation-detail">

    {{-- HEADER --}}
    <section class="moderation-header">
        <div>
            <span class="moderation-eyebrow">
                {{ __('ui.moderation.detail_eyebrow') }}
            </span>

            <h1>{{ __('ui.moderation.detail_title') }}</h1>

            <p>
                {{ __('ui.moderation.detail_description') }}
            </p>
        </div>

        <a
            href="{{ route('admin.documents.moderation.index') }}"
            class="moderation-btn moderation-btn-back"
        >
            ← {{ __('ui.moderation.back_queue') }}
        </a>
    </section>

    @include('partials.alerts')

    @error('document')
        <div class="alert alert-danger" role="alert" aria-live="assertive">
            {{ $message }}
        </div>
    @enderror

    {{-- INFORMASI STATUS --}}
    <div class="moderation-alert">
        <strong>{{ __('ui.moderation.review_tip_title') }}</strong>
        {{ __('ui.moderation.review_tip_text') }}
    </div>

    {{-- INFORMASI DOKUMEN --}}
    <section class="moderation-card">

        <h2>{{ __('ui.moderation.section_main') }}</h2>

        <div class="moderation-grid">

            <div class="moderation-field full">
                <span class="moderation-label">{{ __('ui.moderation.field_title') }}</span>
                <div class="moderation-value">
                    <strong>{{ $document->judul }}</strong>
                </div>
            </div>

            <div class="moderation-field">
                <span class="moderation-label">{{ __('ui.moderation.field_category') }}</span>
                <div class="moderation-value">
                    {{ $document->category?->nama ?? '-' }}
                </div>
            </div>

            <div class="moderation-field">
                <span class="moderation-label">{{ __('ui.moderation.field_program_studi') }}</span>
                <div class="moderation-value">
                    {{ $document->programStudi?->nama ?? '-' }}
                </div>
            </div>

            <div class="moderation-field">
                <span class="moderation-label">{{ __('ui.moderation.field_year') }}</span>
                <div class="moderation-value">
                    {{ $document->tahun_terbit }}
                </div>
            </div>

            <div class="moderation-field">
                <span class="moderation-label">{{ __('ui.moderation.field_language') }}</span>
                <div class="moderation-value">
                    {{ ucfirst($document->bahasa ?? '-') }}
                </div>
            </div>

            <div class="moderation-field">
                <span class="moderation-label">{{ __('ui.moderation.field_uploader') }}</span>
                <div class="moderation-value">
                    {{ $document->uploader?->name ?? '-' }}
                </div>
            </div>

            <div class="moderation-field">
                <span class="moderation-label">{{ __('ui.moderation.field_upload_date') }}</span>
                <div class="moderation-value">
                    {{ $document->created_at?->format('d F Y, H:i') ?? '-' }}
                </div>
            </div>

            <div class="moderation-field">
                <span class="moderation-label">{{ __('ui.moderation.field_file_size') }}</span>
                <div class="moderation-value">
                    {{ $document->file_size
                        ? number_format($document->file_size / 1048576, 2, ',', '.') . ' MB'
                        : '-' }}
                </div>
            </div>

            <div class="moderation-field">
                <span class="moderation-label">{{ __('ui.moderation.field_status') }}</span>
                <div class="moderation-value">
                    <span class="moderation-status">
                        {{ ucfirst($document->status) }}
                    </span>
                </div>
            </div>

            <div class="moderation-field full">
                <span class="moderation-label">{{ __('ui.moderation.field_abstract') }}</span>
                <div class="moderation-value">
                    {{ $document->abstrak ?: __('ui.moderation.abstract_empty') }}
                </div>
            </div>

            <div class="moderation-field full">
                <span class="moderation-label">{{ __('ui.moderation.field_keywords') }}</span>
                <div class="moderation-value">
                    {{ $document->kata_kunci ?: '-' }}
                </div>
            </div>

        </div>

    </section>

    {{-- INFORMASI PUBLIKASI --}}
    <section class="moderation-card">

        <h2>{{ __('ui.moderation.section_publication') }}</h2>

        <div class="moderation-grid">

            <div class="moderation-field">
                <span class="moderation-label">{{ __('ui.documents.isbn') }}</span>
                <div class="moderation-value">
                    {{ $document->isbn_issn ?: '-' }}
                </div>
            </div>

            <div class="moderation-field">
                <span class="moderation-label">{{ __('ui.documents.publisher') }}</span>
                <div class="moderation-value">
                    {{ $document->penerbit ?: '-' }}
                </div>
            </div>

            <div class="moderation-field">
                <span class="moderation-label">{{ __('ui.documents.volume') }}</span>
                <div class="moderation-value">
                    {{ $document->volume ?: '-' }}
                </div>
            </div>

            <div class="moderation-field">
                <span class="moderation-label">{{ __('ui.documents.number_field') }}</span>
                <div class="moderation-value">
                    {{ $document->nomor ?: '-' }}
                </div>
            </div>

            <div class="moderation-field">
                <span class="moderation-label">{{ __('ui.documents.doi') }}</span>
                <div class="moderation-value">
                    {{ $document->doi ?: '-' }}
                </div>
            </div>

            <div class="moderation-field">
                <span class="moderation-label">{{ __('ui.documents.pages') }}</span>
                <div class="moderation-value">
                    {{ $document->halaman ?: '-' }}
                </div>
            </div>

        </div>

    </section>

    {{-- PREVIEW PDF --}}
    <section class="moderation-card">

        <h2>{{ __('ui.moderation.section_file') }}</h2>

        @if ($fileExists)

            <p class="moderation-note">
                {{ __('ui.moderation.file_note') }}
            </p>

            <iframe
                src="{{ route('documents.preview', $document) }}"
                class="moderation-preview"
                title="{{ __('ui.common.preview') }} PDF {{ $document->judul }}"
            ></iframe>

            <div style="margin-top: 15px;">
                <a
                    href="{{ route('documents.preview', $document) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="moderation-btn moderation-btn-back"
                >
                    {{ __('ui.moderation.open_pdf') }}
                </a>
            </div>

        @else

            <div class="moderation-preview-empty">
                <strong>{{ __('ui.moderation.file_missing_title') }}</strong>
                <p>
                    {{ __('ui.moderation.file_missing_description') }}
                </p>
            </div>

        @endif

    </section>

    {{-- FORM PERSETUJUAN DAN PENOLAKAN --}}
    @if ($document->status === 'pending')

        <section class="moderation-card">

            <h2>{{ __('ui.moderation.section_decision') }}</h2>

            <p class="moderation-note">
                {{ __('ui.moderation.decision_note') }}
            </p>

            <div class="moderation-actions">

                {{-- FORM APPROVE --}}
                <div>
                    <h3>{{ __('ui.moderation.approve_title') }}</h3>

                    <p class="moderation-note">
                        {{ __('ui.moderation.approve_description') }}
                    </p>

                    <form
                        method="POST"
                        action="{{ route('admin.documents.moderation.approve', $document) }}"
                        onsubmit="return confirm('{{ __('ui.moderation.approve_confirm') }}')"
                    >
                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="moderation-btn moderation-btn-approve"
                            @disabled(!$fileExists)
                        >
                            ✓ {{ __('ui.moderation.approve_button') }}
                        </button>
                    </form>
                </div>

                {{-- FORM REJECT --}}
                <div>
                    <h3>{{ __('ui.moderation.reject_title') }}</h3>

                    <p class="moderation-note">
                        {{ __('ui.moderation.reject_description') }}
                    </p>

                    <form
                        method="POST"
                        action="{{ route('admin.documents.moderation.reject', $document) }}"
                        onsubmit="return confirm('{{ __('ui.moderation.reject_confirm') }}')"
                    >
                        @csrf
                        @method('PATCH')

                        <label for="rejected_reason">
                            {{ __('ui.moderation.reject_reason_label') }} <strong>*</strong>
                        </label>

                        <textarea
                            id="rejected_reason"
                            name="rejected_reason"
                            class="moderation-textarea"
                            minlength="10"
                            maxlength="2000"
                            required
                            placeholder="{{ __('ui.moderation.reject_placeholder') }}"
                        >{{ old('rejected_reason') }}</textarea>

                        @error('rejected_reason')
                            <div class="moderation-error">
                                {{ $message }}
                            </div>
                        @enderror

                        <button
                            type="submit"
                            class="moderation-btn moderation-btn-reject"
                        >
                            ✕ {{ __('ui.moderation.reject_button') }}
                        </button>
                    </form>
                </div>

            </div>

        </section>

    @else

        <section class="moderation-card">
            <h2>{{ __('ui.moderation.section_status') }}</h2>

            <p>
                {{ __('ui.moderation.decision_made') }}
                <strong>{{ ucfirst($document->status) }}</strong>.
            </p>

            @if ($document->rejected_reason)
                <p>
                    <strong>{{ __('ui.moderation.rejection_reason') }}</strong>
                    {{ $document->rejected_reason }}
                </p>
            @endif

        </section>

    @endif

</div>

@endsection
