@php
    $bookmarkUser = auth()->user();
    $isBookmarked = $document->isBookmarkedBy($bookmarkUser?->id);
    $bookmarkVariant = $bookmarkVariant ?? 'icon';
@endphp

@auth
    @if ($isBookmarked)
        <form
            method="POST"
            action="{{ route('bookmarks.destroy', $document) }}"
            class="bookmark-form"
        >
            @csrf
            @method('DELETE')
            <button
                type="submit"
                class="bookmark-btn is-active {{ $bookmarkVariant === 'full' ? 'bookmark-btn--full' : '' }}"
                title="{{ __('ui.document.bookmarked') }}"
                aria-label="{{ __('ui.document.bookmarked') }}"
                aria-pressed="true"
            >
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M6 3h12a1 1 0 0 1 1 1v17l-7-4-7 4V4a1 1 0 0 1 1-1Z"/>
                </svg>
                @if ($bookmarkVariant === 'full')
                    <span>{{ __('ui.document.bookmarked') }}</span>
                @endif
            </button>
        </form>
    @else
        <form
            method="POST"
            action="{{ route('bookmarks.store', $document) }}"
            class="bookmark-form"
        >
            @csrf
            <button
                type="submit"
                class="bookmark-btn {{ $bookmarkVariant === 'full' ? 'bookmark-btn--full' : '' }}"
                title="{{ __('ui.document.bookmark') }}"
                aria-label="{{ __('ui.document.bookmark') }}"
                aria-pressed="false"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 3h12a1 1 0 0 1 1 1v17l-7-4-7 4V4a1 1 0 0 1 1-1Z"/>
                </svg>
                @if ($bookmarkVariant === 'full')
                    <span>{{ __('ui.document.bookmark') }}</span>
                @endif
            </button>
        </form>
    @endif
@else
    <a
        href="{{ route('login') }}"
        class="bookmark-btn {{ $bookmarkVariant === 'full' ? 'bookmark-btn--full' : '' }}"
        title="{{ __('ui.document.login_to_bookmark') }}"
        aria-label="{{ __('ui.document.login_to_bookmark') }}"
    >
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true">
            <path d="M6 3h12a1 1 0 0 1 1 1v17l-7-4-7 4V4a1 1 0 0 1 1-1Z"/>
        </svg>
        @if ($bookmarkVariant === 'full')
            <span>{{ __('ui.document.login_to_bookmark') }}</span>
        @endif
    </a>
@endauth
