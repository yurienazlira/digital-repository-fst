@extends('layouts.panel')

@section('title', __('ui.documents.detail_page_title'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/documents.css') }}">

    <style>
        .review-card {
            background: #fff;
            border: 1px solid #e7eaf0;
            border-radius: 14px;
            padding: 25px;
            margin-top: 22px;
        }

        .review-title {
            font-size: 24px;
            color: #1a2e5a;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .review-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-top: 22px;
        }

        .review-item {
            padding: 15px;
            background: #f8fafc;
            border-radius: 9px;
            min-width: 0;
        }

        .review-item small {
            display: block;
            color: #64748b;
            margin-bottom: 6px;
        }

        .review-item strong {
            color: #1e293b;
            overflow-wrap: anywhere;
        }

        .review-pdf {
            width: 100%;
            height: 700px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            margin-top: 18px;
        }

        .review-warning {
            background: #fff7ed;
            border: 1px solid #fed7aa;
            padding: 15px;
            border-radius: 9px;
            color: #9a3412;
        }

        .review-rejection {
            margin-top: 22px;
            padding: 18px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            color: #991b1b;
        }

        @media (max-width: 700px) {
            .review-grid {
                grid-template-columns: 1fr;
            }

            .review-card {
                padding: 17px;
            }

            .review-title {
                font-size: 20px;
            }

            .review-pdf {
                height: 500px;
            }
        }
    </style>
@endpush

@section('content')

    @php
        $statusInfo = match ($document->status) {
            'pending' => [
                'label' => __('ui.common.pending'),
                'background' => '#fff7ed',
                'color' => '#9a3412',
            ],
            'approved' => [
                'label' => __('ui.common.approved'),
                'background' => '#dcfce7',
                'color' => '#15803d',
            ],
            'rejected' => [
                'label' => __('ui.common.rejected'),
                'background' => '#fee2e2',
                'color' => '#b91c1c',
            ],
            default => [
                'label' => ucfirst($document->status ?? __('ui.common.unknown')),
                'background' => '#f1f5f9',
                'color' => '#475569',
            ],
        };
    @endphp

    <div class="documents-page">

        <section class="documents-heading">
            <div>
                <span class="documents-eyebrow">
                    Digital Repository FST
                </span>

                <h1>{{ __('ui.documents.detail_title') }}</h1>

                <p>
                    {{ __('ui.documents.detail_description') }}
                </p>
            </div>

            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                @can('update', $document)
                    <a href="{{ route('documents.edit', $document) }}"
                       class="documents-btn documents-btn-primary">
                        {{ __('ui.documents.edit_document') }}
                    </a>
                @endcan

                @can('delete', $document)
                    <form
                        method="POST"
                        action="{{ route('documents.destroy', $document) }}"
                        style="display:inline;margin:0;"
                        onsubmit="return confirm('{{ __('ui.documents.delete_confirm') }}');"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="documents-btn"
                            style="background:#b91c1c;border-color:#b91c1c;color:#fff;"
                        >
                            {{ __('ui.documents.delete_document') }}
                        </button>
                    </form>
                @endcan

                <a href="{{ route('documents.index') }}"
                   class="documents-btn">
                    {{ __('ui.documents.back_to_documents') }}
                </a>
            </div>
        </section>

        @include('partials.alerts')

        <section class="review-card">

            <h2 class="review-title">
                {{ $document->judul }}
            </h2>

            <span style="
                display: inline-block;
                padding: 8px 14px;
                border-radius: 20px;
                font-size: 13px;
                font-weight: 700;
                background: {{ $statusInfo['background'] }};
                color: {{ $statusInfo['color'] }};
            ">
                {{ $statusInfo['label'] }}
            </span>

            <div class="review-grid">

                <div class="review-item">
                    <small>{{ __('ui.documents.uploader') }}</small>
                    <strong>
                        {{ $document->uploader?->name ?? '-' }}
                    </strong>
                </div>

                <div class="review-item">
                    <small>{{ __('ui.documents.uploader_email') }}</small>
                    <strong>
                        {{ $document->uploader?->email ?? '-' }}
                    </strong>
                </div>

                <div class="review-item">
                    <small>{{ __('ui.documents.category') }}</small>
                    <strong>
                        {{ $document->category?->nama ?? '-' }}
                    </strong>
                </div>

                <div class="review-item">
                    <small>{{ __('ui.documents.program_studi') }}</small>
                    <strong>
                        {{ $document->programStudi?->nama ?? '-' }}
                    </strong>
                </div>

                <div class="review-item">
                    <small>{{ __('ui.documents.year_published') }}</small>
                    <strong>{{ $document->tahun_terbit }}</strong>
                </div>

                <div class="review-item">
                    <small>{{ __('ui.documents.language') }}</small>
                    <strong>
                        {{ ucfirst($document->bahasa) }}
                    </strong>
                </div>

                <div class="review-item">
                    <small>{{ __('ui.documents.pages') }}</small>
                    <strong>
                        {{ $document->halaman ?? '-' }}
                    </strong>
                </div>

                <div class="review-item">
                    <small>{{ __('ui.documents.file_size') }}</small>
                    <strong>
                        {{ $document->file_size
                            ? number_format(
                                $document->file_size / 1024,
                                2,
                                ',',
                                '.'
                            ) . ' KB'
                            : '-' }}
                    </strong>
                </div>

                <div class="review-item">
                    <small>{{ __('ui.documents.publisher') }}</small>
                    <strong>
                        {{ $document->penerbit ?? '-' }}
                    </strong>
                </div>

                <div class="review-item">
                    <small>{{ __('ui.documents.isbn') }}</small>
                    <strong>
                        {{ $document->isbn_issn ?? '-' }}
                    </strong>
                </div>

                <div class="review-item">
                    <small>{{ __('ui.documents.volume') }}</small>
                    <strong>
                        {{ $document->volume ?? '-' }}
                    </strong>
                </div>

                <div class="review-item">
                    <small>{{ __('ui.documents.number_field') }}</small>
                    <strong>
                        {{ $document->nomor ?? '-' }}
                    </strong>
                </div>

                <div class="review-item">
                    <small>{{ __('ui.documents.doi') }}</small>
                    <strong>
                        {{ $document->doi ?? '-' }}
                    </strong>
                </div>

                <div class="review-item">
                    <small>{{ __('ui.documents.uploaded_at') }}</small>
                    <strong>
                        {{ $document->created_at?->format('d F Y H:i') ?? '-' }}
                    </strong>
                </div>

            </div>

            @if ($document->authors->isNotEmpty())
                <div style="margin-top: 22px;">
                    <h3 style="color: #1a2e5a; margin-bottom: 10px;">
                        {{ __('ui.documents.author_list') }}
                    </h3>

                    <ol style="padding-left: 22px; color: #475569;">
                        @foreach ($document->authors as $author)
                            <li>
                                {{ $author->nama }}
                                ({{ ucfirst($author->pivot->peran) }})
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endif

            <div style="margin-top: 24px;">
                <h3 style="color: #1a2e5a; margin-bottom: 10px;">
                    {{ __('ui.documents.abstract') }}
                </h3>

                <p style="color: #64748b; line-height: 1.8;">
                    {{ $document->abstrak ?: __('ui.documents.abstract_empty') }}
                </p>
            </div>

            <div style="margin-top: 22px;">
                <h3 style="color: #1a2e5a; margin-bottom: 10px;">
                    {{ __('ui.documents.keywords') }}
                </h3>

                <p style="color: #64748b;">
                    {{ $document->kata_kunci ?: '-' }}
                </p>
            </div>

            @if ($document->status === 'rejected')
                <div class="review-rejection">
                    <strong>{{ __('ui.documents.rejection_reason') }}</strong>

                    <p style="margin-top: 8px; line-height: 1.7;">
                        {{ $document->rejected_reason ?: __('ui.documents.no_reason') }}
                    </p>
                </div>
            @endif

        </section>

        <section class="review-card">

            <h2 style="color: #1a2e5a;">
                {{ __('ui.documents.pdf_file') }}
            </h2>

            @if ($fileExists)

                <iframe
                    src="{{ route('documents.preview', $document) }}"
                    class="review-pdf"
                    title="{{ __('ui.common.preview') }} PDF {{ $document->judul }}"
                ></iframe>

                <div style="margin-top: 15px;">
                    <a href="{{ route('documents.download', $document) }}"
                       class="documents-btn documents-btn-primary">
                        {{ __('ui.documents.download_pdf') }}
                    </a>
                </div>

            @else

                <div class="review-warning">
                    {{ __('ui.documents.pdf_missing') }}
                </div>

            @endif

        </section>

    </div>

@endsection
