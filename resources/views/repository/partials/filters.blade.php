@php
    $showCategory = $showCategory ?? true;
    $showProdi = $showProdi ?? true;
@endphp

<form method="GET" action="{{ $action }}" class="repo-filter-form">

    @if ($filters['q'] !== '')
        <input type="hidden" name="q" value="{{ $filters['q'] }}">
    @endif

    @if ($showCategory)
        <div class="repo-filter-group">
            <label class="repo-filter-label" for="filter-category">{{ __('ui.common.category') }}</label>

            <select name="category" id="filter-category" class="repo-select">
                <option value="">{{ __('ui.common.all_categories') }}</option>

                @foreach ($categories as $categoryOption)
                    <option value="{{ $categoryOption->slug }}"
                        {{ $filters['category'] === $categoryOption->slug ? 'selected' : '' }}>
                        {{ $categoryOption->nama }} ({{ $categoryOption->approved_documents_count }})
                    </option>
                @endforeach
            </select>
        </div>
    @endif

    @if ($showProdi)
        <div class="repo-filter-group">
            <label class="repo-filter-label" for="filter-prodi">{{ __('ui.common.program_studi') }}</label>

            <select name="prodi" id="filter-prodi" class="repo-select">
                <option value="">{{ __('ui.common.all_program_studis') }}</option>

                @foreach ($programStudis as $programStudiOption)
                    <option value="{{ $programStudiOption->kode }}"
                        {{ $filters['prodi'] === $programStudiOption->kode ? 'selected' : '' }}>
                        {{ $programStudiOption->nama }} ({{ $programStudiOption->approved_documents_count }})
                    </option>
                @endforeach
            </select>
        </div>
    @endif

    <div class="repo-filter-group">
        <label class="repo-filter-label" for="filter-tahun">{{ __('ui.common.year') }}</label>

        <select name="tahun" id="filter-tahun" class="repo-select">
            <option value="">{{ __('ui.common.all_years') }}</option>

            @foreach ($years as $year)
                <option value="{{ $year }}"
                    {{ (string) $filters['tahun'] === (string) $year ? 'selected' : '' }}>
                    {{ $year }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="repo-filter-actions">
        <button type="submit" class="repo-btn repo-btn-primary">
            {{ __('ui.common.apply') }}
        </button>

        <a href="{{ $action }}" class="repo-btn repo-btn-light">
            {{ __('ui.common.reset') }}
        </a>
    </div>
</form>

@if ($categories->isNotEmpty())
    <div class="repo-filter-group repo-filter-group--links">
        <span class="repo-filter-label">{{ __('ui.repository.other_collections') }}</span>

        <div class="repo-filter-links">
            @foreach ($categories as $collection)
                <a href="{{ route('repository.category', $collection) }}"
                   class="repo-filter-link {{ isset($category) && $category->is($collection) ? 'active' : '' }}">
                    {{ $collection->nama }}
                    <span>{{ $collection->approved_documents_count }}</span>
                </a>
            @endforeach
        </div>
    </div>
@endif
