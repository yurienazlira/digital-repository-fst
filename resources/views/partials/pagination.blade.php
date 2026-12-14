@if ($paginator->hasPages())
    <nav class="repo-pagination" aria-label="{{ __('ui.pagination.navigation') }}">
        <ul>
            @if ($paginator->onFirstPage())
                <li class="disabled"><span>{{ __('ui.pagination.previous') }}</span></li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev">{{ __('ui.pagination.previous') }}</a>
                </li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="disabled"><span>{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page === $paginator->currentPage())
                            <li class="active">
                                <span aria-current="page">{{ $page }}</span>
                            </li>
                        @else
                            <li><a href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next">{{ __('ui.pagination.next') }}</a>
                </li>
            @else
                <li class="disabled"><span>{{ __('ui.pagination.next') }}</span></li>
            @endif
        </ul>

        <p class="repo-pagination-info">
            {{ __('ui.pagination.showing', [
                'first' => $paginator->firstItem(),
                'last' => $paginator->lastItem(),
                'total' => number_format($paginator->total(), 0, ',', '.'),
            ]) }}
        </p>
    </nav>
@endif
