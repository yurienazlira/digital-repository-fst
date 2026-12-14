@extends('layouts.panel')

@section('title', __('ui.moderation.page_title'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/documents.css') }}">
@endpush

@section('content')
    <div class="documents-page">

        {{-- Header halaman --}}
        <section class="documents-heading">
            <div>
                <span class="documents-eyebrow">{{ __('ui.moderation.eyebrow') }}</span>
                <h1>{{ __('ui.moderation.title') }}</h1>
                <p>
                    {{ __('ui.moderation.description') }}
                </p>
            </div>

            <a href="{{ route('admin.dashboard') }}"
               class="documents-btn">
                {{ __('ui.moderation.back_dashboard') }}
            </a>
        </section>

        @include('partials.alerts')

        @error('document')
            <div class="alert alert-danger" role="alert" aria-live="assertive">
                {{ $message }}
            </div>
        @enderror

        {{-- Ringkasan antrean --}}
        <section class="document-list-card">

            <div class="document-list-heading">
                <div>
                    <h2>{{ __('ui.moderation.queue_title') }}</h2>
                    <p>
                        {{ __('ui.moderation.queue_description', ['count' => number_format($pendingCount, 0, ',', '.')]) }}
                    </p>
                </div>

                <span class="document-status status-pending">
                    {{ __('ui.moderation.pending_status') }}
                </span>
            </div>

            {{-- Kondisi antrean kosong --}}
            @if ($documents->isEmpty())

                <div class="document-empty">
                    <div class="document-empty-icon">PDF</div>

                    <h3>{{ __('ui.moderation.empty_title') }}</h3>

                    <p>
                        {{ __('ui.moderation.empty_description') }}
                    </p>
                </div>

            @else

                {{-- Tabel antrean --}}
                <div class="document-table-wrapper">

                    <table class="document-table">

                        <thead>
                            <tr>
                                <th>{{ __('ui.moderation.number') }}</th>
                                <th>{{ __('ui.moderation.document_info') }}</th>
                                <th>{{ __('ui.moderation.category') }}</th>
                                <th>{{ __('ui.moderation.program_studi') }}</th>
                                <th>{{ __('ui.moderation.uploader') }}</th>
                                <th>{{ __('ui.moderation.year') }}</th>
                                <th>{{ __('ui.moderation.upload_date') }}</th>
                                <th>{{ __('ui.moderation.status') }}</th>
                                <th>{{ __('ui.moderation.actions') }}</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($documents as $document)

                                <tr>
                                    <td>
                                        {{ $documents->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <div class="document-title-cell">
                                            <strong>
                                                {{ $document->judul }}
                                            </strong>

                                            @if ($document->penerbit)
                                                <small>
                                                    {{ $document->penerbit }}
                                                </small>
                                            @endif
                                        </div>
                                    </td>

                                    <td>
                                        {{ $document->category?->nama ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $document->programStudi?->singkatan
                                            ?? $document->programStudi?->nama
                                            ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $document->uploader?->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $document->tahun_terbit }}
                                    </td>

                                    <td>
                                        {{ $document->created_at?->format('d M Y') ?? '-' }}
                                    </td>

                                    <td>
                                        <span class="document-status status-pending">
                                            {{ __('ui.moderation.pending') }}
                                        </span>
                                    </td>

                                    <td>
                                        <a
                                            href="{{ route('admin.documents.moderation.show', $document) }}"
                                            class="documents-btn documents-btn-primary"
                                        >
                                            {{ __('ui.moderation.check') }}
                                        </a>
                                    </td>
                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                {{-- Pagination --}}
                <div class="document-pagination">
                    {{ $documents->links() }}
                </div>

            @endif

        </section>

        {{-- Informasi --}}
        <div class="document-information">
            <strong>{{ __('ui.moderation.information') }}</strong>

            {{ __('ui.moderation.information_text') }}
        </div>

    </div>
@endsection
