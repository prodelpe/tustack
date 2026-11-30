@if($paginator->hasPages())
    <nav class="pager">
        @if($paginator->onFirstPage())
            <span class="btn" aria-disabled="true">{{ __('common.previous') }}</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn">{{ __('common.previous') }}</a>
        @endif

        <span>{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>

        @if($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn">{{ __('common.next') }}</a>
        @else
            <span class="btn" aria-disabled="true">{{ __('common.next') }}</span>
        @endif
    </nav>
@endif
