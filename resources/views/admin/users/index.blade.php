@extends('layouts.panel')

@section('title', __('ui.users.title').' — Digital Repository FST UIN Jakarta')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/users.css') }}">
@endpush

@section('content')
    <section class="panel-hero panel-hero-admin">
        <div class="panel-hero-copy">
            <span class="panel-eyebrow">{{ __('ui.users.role') }}</span>
            <h1>{{ __('ui.users.title') }}</h1>
            <p>{{ __('ui.users.description') }}</p>
        </div>
        <div class="panel-hero-icon" aria-hidden="true">👥</div>
    </section>

    @include('partials.alerts')

    @error('user')
        <div class="alert alert-danger" role="alert" aria-live="assertive">
            {{ $message }}
        </div>
    @enderror

    <div class="user-summary-grid">
        <a href="{{ route('admin.users.index', array_filter(['q' => $search])) }}"
           class="user-summary-card {{ $role === '' ? 'is-active' : '' }}">
            <span class="user-summary-value">{{ number_format($totalUsers, 0, ',', '.') }}</span>
            <span class="user-summary-label">{{ __('ui.users.total_users') }}</span>
        </a>

        @foreach (\App\Models\User::ROLE_LABELS as $value => $label)
            <a href="{{ route('admin.users.index', array_filter(['role' => $value, 'q' => $search])) }}"
               class="user-summary-card {{ $role === $value ? 'is-active' : '' }}">
                <span class="user-summary-value">{{ number_format($roleCounts[$value] ?? 0, 0, ',', '.') }}</span>
                <span class="user-summary-label">
                    <span class="user-summary-dot role-dot-{{ $value }}" aria-hidden="true"></span>
                    {{ $label }}
                </span>
            </a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="user-toolbar" role="search">
        <div class="user-search">
            <label for="q" class="sr-only">{{ __('ui.users.search_label') }}</label>
            <svg class="user-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7"></circle>
                <path d="m20 20-3.2-3.2"></path>
            </svg>
            <input id="q" name="q" type="search" value="{{ $search }}"
                   placeholder="{{ __('ui.users.search_placeholder') }}">
        </div>

        <div class="user-filter">
            <label for="role" class="sr-only">{{ __('ui.users.role_filter') }}</label>
            <select id="role" name="role">
                <option value="">{{ __('ui.users.all_roles') }}</option>
                @foreach (\App\Models\User::ROLE_LABELS as $value => $label)
                    <option value="{{ $value }}" @selected($role === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="user-btn user-btn-navy">{{ __('ui.users.apply') }}</button>

        @if ($search !== '' || $role !== '')
            <a href="{{ route('admin.users.index') }}" class="user-btn user-btn-ghost">{{ __('ui.users.reset') }}</a>
        @endif

        <a href="{{ route('admin.users.create') }}" class="user-btn user-btn-gold">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                 aria-hidden="true">
                <path d="M12 5v14M5 12h14"></path>
            </svg>
            {{ __('ui.users.add') }}
        </a>
    </form>

    <section class="user-table-card" aria-labelledby="user-table-title">
        <div class="user-table-head">
            <div>
                <h2 class="panel-section-title" id="user-table-title">{{ __('ui.users.list_title') }}</h2>
                <p class="panel-section-sub">
                    @if ($users->total() > 0)
                        {{ __('ui.users.showing', ['first' => $users->firstItem(), 'last' => $users->lastItem(), 'total' => number_format($users->total(), 0, ',', '.')]) }}
                    @else
                        {{ __('ui.users.no_match') }}
                    @endif
                </p>
            </div>
            <span class="user-count-pill">{{ __('ui.users.accounts', ['count' => number_format($users->total(), 0, ',', '.')]) }}</span>
        </div>

        <div class="user-table-wrap">
            <table class="user-table">
                <thead>
                    <tr>
                        <th scope="col">{{ __('ui.users.user') }}</th>
                        <th scope="col">{{ __('ui.users.role') }}</th>
                        <th scope="col">{{ __('ui.users.nim_nip') }}</th>
                        <th scope="col">{{ __('ui.users.program_studi') }}</th>
                        <th scope="col" class="user-col-actions">{{ __('ui.users.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td data-label="{{ __('ui.users.user') }}">
                                <div class="user-identity">
                                    <span class="user-avatar" aria-hidden="true">
                                        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                                    </span>
                                    <span class="user-identity-text">
                                        <span class="user-name">
                                            {{ $user->name }}
                                            @if ($user->is(auth()->user()))
                                                <span class="user-self-badge">{{ __('ui.users.you') }}</span>
                                            @endif
                                        </span>
                                        <span class="user-email">{{ $user->email }}</span>
                                    </span>
                                </div>
                            </td>
                            <td data-label="{{ __('ui.users.role') }}">
                                <span class="role-badge role-{{ $user->role }}">{{ $user->roleLabel() }}</span>
                            </td>
                            <td data-label="{{ __('ui.users.nim_nip') }}">
                                <span class="user-mono">{{ $user->nim_nip ?: '—' }}</span>
                            </td>
                            <td data-label="{{ __('ui.users.program_studi') }}">
                                {{ $user->programStudi?->nama ?? '—' }}
                            </td>
                            <td data-label="{{ __('ui.users.actions') }}" class="user-col-actions">
                                <div class="user-actions">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="user-action-edit">
                                        {{ __('ui.users.edit') }}
                                    </a>

                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                          class="user-delete-form"
                                          onsubmit="return confirm('{{ __('ui.users.delete_confirm') }}');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="user-action-delete"
                                                @disabled($user->is(auth()->user()))
                                                @if ($user->is(auth()->user())) title="{{ __('ui.users.cannot_delete_self') }}" @endif>
                                            {{ __('ui.users.delete') }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="user-empty">
                                <span class="user-empty-icon" aria-hidden="true">🔍</span>
                                <strong>{{ __('ui.users.empty_title') }}</strong>
                                <span>{{ __('ui.users.empty_description') }}</span>
                                @if ($search !== '' || $role !== '')
                                    <a href="{{ route('admin.users.index') }}" class="user-btn user-btn-ghost">{{ __('ui.users.remove_filter') }}</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <nav class="user-pagination" aria-label="{{ __('ui.users.pagination') }}">
                @if ($users->onFirstPage())
                    <span class="user-page-link is-disabled" aria-disabled="true">{{ __('ui.pagination.previous') }}</span>
                @else
                    <a href="{{ $users->previousPageUrl() }}" class="user-page-link" rel="prev">{{ __('ui.pagination.previous') }}</a>
                @endif

                <span class="user-page-info">
                    {{ __('ui.users.page_of', ['page' => $users->currentPage(), 'total' => $users->lastPage()]) }}
                </span>

                @if ($users->hasMorePages())
                    <a href="{{ $users->nextPageUrl() }}" class="user-page-link" rel="next">{{ __('ui.pagination.next') }}</a>
                @else
                    <span class="user-page-link is-disabled" aria-disabled="true">{{ __('ui.pagination.next') }}</span>
                @endif
            </nav>
        @endif
    </section>
@endsection

