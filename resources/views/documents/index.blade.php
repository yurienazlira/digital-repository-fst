@extends('layouts.panel')

@section('title', __('ui.documents.page_title'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/documents.css') }}">

    <style>
        .my-documents-card {
            background: #fff;
            border: 1px solid #e7eaf0;
            border-radius: 14px;
            overflow: hidden;
        }

        .my-documents-table-wrapper {
            overflow-x: auto;
        }

        .my-documents-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        .my-documents-table th,
        .my-documents-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e7eaf0;
            font-size: 13px;
        }

        .my-documents-table th {
            background: #f8fafc;
            color: #475569;
            font-weight: 700;
        }

        .my-document-title {
            display: block;
            font-weight: 700;
            color: #1a2e5a;
            margin-bottom: 5px;
        }

        .my-document-subtitle {
            color: #64748b;
            font-size: 11px;
        }

        .my-document-status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .my-document-status.pending {
            background: #fff7ed;
            color: #c2410c;
        }

        .my-document-status.approved {
            background: #dcfce7;
            color: #15803d;
        }

        .my-document-status.rejected {
            background: #fee2e2;
            color: #b91c1c;
        }

        .my-document-status.draft {
            background: #f1f5f9;
            color: #475569;
        }

        .my-document-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .my-document-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 7px 10px;
            border-radius: 7px;
            background: #1a2e5a;
            color: #fff;
            text-decoration: none;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .my-document-action:hover {
            background: #29477f;
            color: #fff;
        }

        .my-document-action--danger {
            background: #b91c1c;
            border: 0;
            cursor: pointer;
            font-family: inherit;
        }

        .my-document-action--danger:hover {
            background: #991b1b;
        }

        .my-document-delete-form {
            display: inline;
            margin: 0;
        }

        .my-documents-empty {
            padding: 65px 20px;
            text-align: center;
        }

        .my-documents-empty h3 {
            color: #1e293b;
            margin-bottom: 8px;
        }

        .my-documents-empty p {
            color: #64748b;
            margin-bottom: 20px;
        }

        .my-documents-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 22px;
        }

        .my-documents-toolbar h2 {
            color: #1a2e5a;
            font-size: 19px;
            margin: 0;
        }

        .my-documents-toolbar p {
            color: #64748b;
            font-size: 12px;
            margin-top: 5px;
        }

        .my-documents-pagination {
            padding: 20px;
        }
    </style>
@endpush

@section('content')

    <div class="documents-page">

        <section class="documents-heading">
            <div>
                <span class="documents-eyebrow">
                    Digital Repository
                </span>

                <h1>
                    {{ auth()->user()->isAdmin()
                        ? __('ui.documents.list_title')
                        : __('ui.documents.my_title') }}
                </h1>

                <p>
                    {{ __('ui.documents.listing_description') }}
                </p>
            </div>

            <div style="display:flex;gap:10px;flex-wrap:wrap;">

                @if (auth()->user()->isAdmin())
                    <a
                        href="{{ route('admin.documents.moderation.index') }}"
                        class="documents-btn documents-btn-light"
                    >
                        {{ __('ui.documents.moderation_queue') }}
                    </a>
                @endif

                @can('create', \App\Models\Document::class)
                    <a
                        href="{{ route('documents.create') }}"
                        class="documents-btn"
                    >
                        {{ __('ui.documents.upload_document') }}
                    </a>
                @endcan

            </div>
        </section>

        @include('partials.alerts')

        <section class="my-documents-card">

            <div class="my-documents-toolbar">
                <div>
                    <h2>{{ __('ui.documents.table_title') }}</h2>

                    <p>
                        {{ __('ui.documents.table_description') }}
                    </p>
                </div>

                <strong style="color:#1a2e5a;font-size:14px;">
                    {{ __('ui.documents.total_documents', ['count' => $documents->total()]) }}
                </strong>
            </div>

            @if ($documents->isEmpty())

                <div class="my-documents-empty">

                    <div style="font-size:45px;margin-bottom:15px;">
                        &#128196;
                    </div>

                    <h3>{{ __('ui.documents.empty_title') }}</h3>

                    <p>
                        {{ __('ui.documents.empty_description') }}
                    </p>

                    @can('create', \App\Models\Document::class)
                        <a
                            href="{{ route('documents.create') }}"
                            class="documents-btn"
                        >
                            {{ __('ui.documents.upload_now') }}
                        </a>
                    @endcan

                </div>

            @else

                <div class="my-documents-table-wrapper">

                    <table class="my-documents-table">

                        <thead>
                            <tr>
                                <th>{{ __('ui.documents.number') }}</th>
                                <th>{{ __('ui.documents.title') }}</th>
                                <th>{{ __('ui.documents.authors') }}</th>
                                <th>{{ __('ui.documents.category') }}</th>
                                <th>{{ __('ui.documents.program_studi') }}</th>
                                <th>{{ __('ui.documents.year') }}</th>
                                <th>{{ __('ui.documents.status') }}</th>
                                <th>{{ __('ui.documents.upload_date') }}</th>
                                <th>{{ __('ui.documents.actions') }}</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($documents as $document)

                                <tr>

                                    <td>
                                        {{ $documents->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <span class="my-document-title">
                                            {{ $document->judul }}
                                        </span>

                                        <span class="my-document-subtitle">
                                            {{ $document->slug }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $document->authors->pluck('nama')->filter()->implode(', ') ?: '-' }}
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
                                        {{ $document->tahun_terbit }}
                                    </td>

                                    <td>
                                        <span class="my-document-status {{ $document->status }}">

                                            @switch($document->status)

                                                @case('pending')
                                                    {{ __('ui.common.pending') }}
                                                    @break

                                                @case('approved')
                                                    {{ __('ui.common.approved') }}
                                                    @break

                                                @case('rejected')
                                                    {{ __('ui.common.rejected') }}
                                                    @break

                                                @case('draft')
                                                    {{ __('ui.common.draft') }}
                                                    @break

                                                @default
                                                    {{ ucfirst($document->status) }}

                                            @endswitch

                                        </span>
                                    </td>

                                    <td>
                                        {{ $document->created_at?->format('d/m/Y H:i') ?? '-' }}
                                    </td>

                                    <td>
                                        <div class="my-document-actions">

                                            @can('update', $document)
                                                <a
                                                    href="{{ route('documents.edit', $document) }}"
                                                    class="my-document-action"
                                                >
                                                    {{ __('ui.documents.edit_document') }}
                                                </a>
                                            @endcan

                                            <a
                                                href="{{ route('documents.show', $document) }}"
                                                class="my-document-action"
                                            >
                                                {{ __('ui.documents.detail') }}
                                            </a>

                                            <a
                                                href="{{ route('documents.preview', $document) }}"
                                                class="my-document-action"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                            >
                                                {{ __('ui.documents.check_pdf') }}
                                            </a>

                                            <a
                                                href="{{ route('documents.download', $document) }}"
                                                class="my-document-action"
                                            >
                                                {{ __('ui.documents.download') }}
                                            </a>

                                            @can('delete', $document)
                                                <form
                                                    method="POST"
                                                    action="{{ route('documents.destroy', $document) }}"
                                                    class="my-document-delete-form"
                                                    onsubmit="return confirm('{{ __('ui.documents.delete_confirm') }}');"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="my-document-action my-document-action--danger"
                                                    >
                                                        {{ __('ui.documents.delete') }}
                                                    </button>
                                                </form>
                                            @endcan

                                        </div>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="my-documents-pagination">
                    {{ $documents->links() }}
                </div>

            @endif

        </section>

    </div>

@endsection
