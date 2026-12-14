@extends('layouts.app')

@section('title', __('ui.common.app_full_name'))

@section('content')

@php
    $categoryIcons = [
        'jurnal' => '📰',
        'skripsi' => '🎓',
        'penelitian' => '🔬',
        'artikel' => '📝',
        'laporan' => '📋',
    ];

    $categoryColors = ['c-gold', 'c-navy', 'c-blue', 'c-green', 'c-red', 'c-purple'];
@endphp

{{-- ============================================================
     1. HERO SECTION
     ============================================================ --}}
<section class="hero">
    <div class="hero-geo hero-geo-1"></div>
    <div class="hero-geo hero-geo-2"></div>
    <div class="hero-geo hero-geo-3"></div>

    <div class="container">
        <div class="hero-inner">

            {{-- LEFT: Content --}}
            <div class="hero-content">

                <div class="hero-eyebrow">
                    <span class="hero-dot"></span>
                    {{ __('ui.home.hero_eyebrow') }}
                </div>

                <h1 class="hero-title">
                    {{ __('ui.home.hero_title_line_1') }}<br>
                    {{ __('ui.home.hero_title_line_2') }} <span class="text-gold">{{ __('ui.home.hero_title_highlight') }}</span><br>
                    {{ __('ui.home.hero_title_line_3') }}
                </h1>

                <p class="hero-desc">
                    {{ __('ui.home.hero_description') }}
                </p>

                {{-- Search Bar --}}
                <div class="hero-search-wrap">
                    <form class="hero-search-box" action="{{ route('repository.index') }}" method="GET">
                        <select name="category" class="search-type" aria-label="{{ __('ui.common.category') }}">
                            <option value="">{{ __('ui.common.all') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->slug }}"
                                    {{ request('category') === $category->slug ? 'selected' : '' }}>
                                    {{ $category->nama }}
                                </option>
                            @endforeach
                        </select>
                        <input
                            type="text"
                            name="q"
                            class="search-field"
                            value="{{ request('q') }}"
                            placeholder="{{ __('ui.home.search_placeholder') }}"
                            autocomplete="off"
                        >
                        <button type="submit" class="search-submit">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2.5"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                            </svg>
                            {{ __('ui.common.search') }}
                        </button>
                    </form>

                    @if ($popularKeywords->isNotEmpty())
                        <div class="search-hints">
                            <span class="search-hint-label">{{ __('ui.home.popular') }}</span>
                            @foreach ($popularKeywords as $keyword)
                                <a href="{{ route('repository.index', ['q' => $keyword]) }}"
                                   class="search-hint"
                                   style="text-decoration:none;">
                                    {{ $keyword }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="hero-actions">
                    <a href="{{ route('repository.index') }}" class="btn-hero-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 01-2 2H4a2 2 0 01-2-2V5a2 2 0 012-2h5l2 3h9a2 2 0 012 2z"/></svg>
                        {{ __('ui.home.explore') }}
                    </a>
                    <a href="{{ route('repository.guide') }}" class="btn-hero-outline">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                        {{ __('ui.home.guide') }}
                    </a>

                    @auth
                        @can('create', \App\Models\Document::class)
                            <a href="{{ route('documents.create') }}" class="btn-hero-outline">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                {{ __('ui.home.upload') }}
                            </a>
                        @endcan
                    @endauth
                </div>
            </div>

            {{-- RIGHT: Stats Panel --}}
            <div class="hero-panel">
                <div class="hero-panel-title">📊 {{ __('ui.home.stats_title') }}</div>

                <div class="hero-stat-row">
                    <div class="hero-stat-icon hsi-gold">📄</div>
                    <div class="hero-stat-info">
                        <div class="num" data-count="{{ $stats['total_documents'] }}">0</div>
                        <div class="lbl">{{ __('ui.home.total_documents') }}</div>
                    </div>
                </div>

                <div class="hero-stat-row">
                    <div class="hero-stat-icon hsi-blue">📂</div>
                    <div class="hero-stat-info">
                        <div class="num" data-count="{{ $stats['total_categories'] }}">0</div>
                        <div class="lbl">{{ __('ui.home.total_categories') }}</div>
                    </div>
                </div>

                <div class="hero-stat-row">
                    <div class="hero-stat-icon hsi-green">🏫</div>
                    <div class="hero-stat-info">
                        <div class="num" data-count="{{ $stats['total_program_studis'] }}">0</div>
                        <div class="lbl">{{ __('ui.home.total_program_studis') }}</div>
                    </div>
                </div>

                <div class="hero-stat-row">
                    <div class="hero-stat-icon hsi-purple">👤</div>
                    <div class="hero-stat-info">
                        <div class="num" data-count="{{ $stats['total_users'] }}">0</div>
                        <div class="lbl">{{ __('ui.home.total_users') }}</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ============================================================
     2. QUICK ACCESS
     ============================================================ --}}
<section class="quick-access" id="quick-access">
    <div class="container">
        <div class="section-head center reveal">
            <span class="section-label">⚡ {{ __('ui.home.quick_access') }}</span>
            <h2 class="section-title">{{ __('ui.home.find_collection') }}</h2>
            <p class="section-subtitle">{{ __('ui.home.find_collection_description') }}</p>
            <div class="section-divider"></div>
        </div>

        <div class="qa-grid">
            @foreach ($categories as $index => $category)
                <a href="{{ route('repository.category', $category) }}"
                   class="qa-card {{ $categoryColors[$index % count($categoryColors)] }} reveal"
                   data-delay="{{ $index * 60 }}">
                    <div class="qa-icon {{ $categoryColors[$index % count($categoryColors)] }}">
                        {{ $categoryIcons[$category->slug] ?? '📄' }}
                    </div>
                    <div class="qa-label">{{ $category->nama }}</div>
                    <div class="qa-count">
                        {{ __('ui.home.documents_count', ['count' => number_format($category->approved_documents_count, 0, ',', '.')]) }}
                    </div>
                </a>
            @endforeach

            <a href="{{ route('repository.statistics') }}" class="qa-card c-purple reveal" data-delay="300">
                <div class="qa-icon c-purple">📊</div>
                <div class="qa-label">{{ __('ui.home.statistics') }}</div>
                <div class="qa-count">{{ __('ui.home.view_data') }}</div>
            </a>
        </div>
    </div>
</section>

{{-- ============================================================
     3. STATS BAND
     ============================================================ --}}
<section class="stats-band">
    <div class="container">
        <div class="stats-row">
            <div class="stat-item">
                <div class="stat-num"><span data-count="{{ $stats['total_documents'] }}">0</span></div>
                <div class="stat-lbl">{{ __('ui.home.total_documents') }}</div>
            </div>
            <div class="stat-item">
                <div class="stat-num"><span data-count="{{ $stats['total_categories'] }}">0</span></div>
                <div class="stat-lbl">{{ __('ui.home.total_categories') }}</div>
            </div>
            <div class="stat-item">
                <div class="stat-num"><span data-count="{{ $stats['total_program_studis'] }}">0</span></div>
                <div class="stat-lbl">{{ __('ui.home.total_program_studis') }}</div>
            </div>
            <div class="stat-item">
                <div class="stat-num"><span data-count="{{ $stats['total_users'] }}">0</span></div>
                <div class="stat-lbl">{{ __('ui.home.total_users') }}</div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     4. DOKUMEN TERBARU
     ============================================================ --}}
<section class="section-wrap bg-white" id="recent">
    <div class="container">
        <div class="section-head reveal" style="display:flex;align-items:flex-end;justify-content:space-between;gap:1rem;flex-wrap:wrap">
            <div>
                <span class="section-label">🕐 {{ __('ui.home.latest') }}</span>
                <h2 class="section-title">{{ __('ui.home.latest_documents') }}</h2>
                <p class="section-subtitle">{{ __('ui.home.latest_description') }}</p>
                <div class="section-divider"></div>
            </div>
            <a href="{{ route('repository.index') }}" class="btn-view-all" style="margin:0;white-space:nowrap">{{ __('ui.home.view_all') }} →</a>
        </div>

        {{-- Filter Bar --}}
        <div class="filter-bar reveal">
            <button type="button" class="filter-pill active" data-filter="all">{{ __('ui.common.all') }}</button>
            @foreach ($categories as $category)
                <button type="button" class="filter-pill" data-filter="{{ $category->slug }}">
                    {{ $category->nama }}
                </button>
            @endforeach
        </div>

        @if ($featuredDocuments->isEmpty())
            <div class="repo-empty" style="background:#fff;">
                <h3>{{ __('ui.home.no_documents_title') }}</h3>
                <p>{{ __('ui.home.no_documents_description') }}</p>
                @auth
                    @can('create', \App\Models\Document::class)
                        <a href="{{ route('documents.create') }}" class="btn-view-all">{{ __('ui.home.upload') }}</a>
                    @endcan
                @else
                    <a href="{{ route('login') }}" class="btn-view-all">{{ __('ui.home.login_to_upload') }}</a>
                @endauth
            </div>
        @else
            <div class="docs-grid">
                @foreach ($featuredDocuments as $document)
                    @include('repository.partials.document-card', ['document' => $document])
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- ============================================================
     5. KATEGORI KOLEKSI
     ============================================================ --}}
<section class="section-wrap bg-gray" id="categories">
    <div class="container">
        <div class="section-head center reveal">
            <span class="section-label">📂 {{ __('ui.home.categories') }}</span>
            <h2 class="section-title">{{ __('ui.home.categories_title') }}</h2>
            <p class="section-subtitle">{{ __('ui.home.categories_description') }}</p>
            <div class="section-divider"></div>
        </div>

        <div class="cat-grid">
            @foreach ($categories as $index => $category)
                <a href="{{ route('repository.category', $category) }}"
                   class="cat-card reveal"
                   data-delay="{{ $index * 70 }}">
                    <div class="cat-icon-wrap" style="background:rgba(201,162,39,.12)">
                        {{ $categoryIcons[$category->slug] ?? '📄' }}
                    </div>
                    <div class="cat-name">{{ $category->nama }}</div>
                    <div class="cat-num">
                        <strong>{{ number_format($category->approved_documents_count, 0, ',', '.') }}</strong>
                        {{ __('ui.common.documents') }}
                    </div>
                </a>
            @endforeach
        </div>

        <div class="text-center" style="margin-top:2rem;">
            <a href="{{ route('repository.categories') }}" class="btn-view-all" style="margin:0;">
                {{ __('ui.home.all_collections') }} →
            </a>
        </div>
    </div>
</section>

{{-- ============================================================
     6. PROGRAM STUDI
     ============================================================ --}}
<section class="section-wrap bg-white" id="prodi">
    <div class="container">
        <div class="section-head reveal" style="display:flex;align-items:flex-end;justify-content:space-between;gap:1rem;flex-wrap:wrap">
            <div>
                <span class="section-label">🏫 {{ __('ui.home.program_studis') }}</span>
                <h2 class="section-title">{{ __('ui.home.program_studis_title') }}</h2>
                <p class="section-subtitle">{{ __('ui.home.program_studis_description') }}</p>
                <div class="section-divider"></div>
            </div>
            <a href="{{ route('repository.program-studi.index') }}" class="btn-view-all" style="margin:0;white-space:nowrap">{{ __('ui.home.all_program_studis') }} →</a>
        </div>

        <div class="prodi-grid">
            @foreach ($programStudis as $index => $programStudi)
                <a href="{{ route('repository.program-studi.show', $programStudi) }}"
                   class="prodi-card reveal"
                   data-delay="{{ ($index % 4) * 50 }}">
                    <div class="prodi-icon">🏛️</div>
                    <div>
                        <div class="prodi-name">{{ $programStudi->nama }}</div>
                        <div class="prodi-count">
                            {{ __('ui.home.documents_count', ['count' => number_format($programStudi->approved_documents_count, 0, ',', '.')]) }}
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================
     7. CTA BANNER
     ============================================================ --}}
<section class="cta-banner">
    <div class="container cta-inner">
        <span class="section-label" style="background:rgba(201,162,39,.2);color:var(--gold-light);border:none;border-radius:4px;">📢 {{ __('ui.home.cta_information') }}</span>
        <h2 style="margin-top:.75rem">{{ __('ui.home.cta_title') }}</h2>
        <p>{{ __('ui.home.cta_description') }}</p>
        <div class="cta-actions">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-cta-gold">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                    {{ __('ui.home.open_dashboard') }}
                </a>
            @else
                <a href="{{ route('login') }}" class="btn-cta-gold">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                    {{ __('ui.home.login_now') }}
                </a>
            @endauth
            <a href="{{ route('repository.guide') }}" class="btn-cta-outline">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                {{ __('ui.home.usage_guide') }}
            </a>
        </div>
    </div>
</section>

@endsection
