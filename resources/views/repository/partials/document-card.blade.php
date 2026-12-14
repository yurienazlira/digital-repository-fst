@php
    $categorySlug = $document->category?->slug ?? 'jurnal';

    $badgeSlug = in_array(
        $categorySlug,
        ['jurnal', 'skripsi', 'penelitian', 'artikel', 'laporan'],
        true
    ) ? $categorySlug : 'jurnal';

    $badgeIcons = [
        'jurnal' => '📰',
        'skripsi' => '🎓',
        'penelitian' => '🔬',
        'artikel' => '📝',
        'laporan' => '📋',
    ];

    $authorNames = $document->authors
        ->pluck('nama')
        ->filter()
        ->implode(', ');

    $excerpt = \Illuminate\Support\Str::limit(
        trim(strip_tags((string) $document->abstrak)),
        150
    );

    $publishedAt = $document->approved_at ?? $document->created_at;
@endphp

<article
    class="doc-card reveal"
    data-cat="{{ $categorySlug }}"
    data-delay="{{ ($loop->index ?? 0) * 60 }}"
>
    <div class="doc-card-top">
        <div>
            <span class="doc-badge badge-{{ $badgeSlug }}">
                {{ $badgeIcons[$badgeSlug] }} {{ $document->category?->nama ?? __('ui.common.document') }}
            </span>

            <h3 class="doc-title">
                <a href="{{ route('repository.show', $document) }}"
                   style="color:inherit;text-decoration:none;">
                    {{ $document->judul }}
                </a>
            </h3>
        </div>
    </div>

    <div class="doc-body">
        <div class="doc-author">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            {{ $authorNames !== '' ? $authorNames : __('ui.repository.author_unknown') }}
            @if ($document->programStudi)
                — {{ $document->programStudi->singkatan ?? $document->programStudi->nama }},
                {{ $document->tahun_terbit }}
            @endif
        </div>

        <p class="doc-excerpt">
            {{ $excerpt !== '' ? $excerpt : __('ui.repository.abstract_empty') }}
        </p>
    </div>

    <div class="doc-footer">
        <div class="doc-meta">
            <span>📅 {{ $publishedAt?->format('M Y') ?? '-' }}</span>
            <span>⬇️ {{ number_format($document->download_count, 0, ',', '.') }}</span>
            <span>👁 {{ number_format($document->view_count, 0, ',', '.') }}</span>
        </div>

        <div class="doc-footer-actions">
            @include('partials.bookmark-button', ['document' => $document])

            <a href="{{ route('repository.show', $document) }}" class="doc-read-link">
                {{ __('ui.repository.read') }} <span>→</span>
            </a>
        </div>
    </div>
</article>
