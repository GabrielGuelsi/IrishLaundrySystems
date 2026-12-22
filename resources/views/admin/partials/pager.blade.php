{{-- Newer / Older links under a list. $list: a paginator. --}}
@if ($list->hasPages())
<div class="card-footer d-flex justify-content-between small">
    <span>@if ($list->previousPageUrl())<a href="{{ $list->previousPageUrl() }}">Newer</a>@endif</span>
    <span class="text-muted">Page {{ $list->currentPage() }} of {{ $list->lastPage() }}</span>
    <span>@if ($list->nextPageUrl())<a href="{{ $list->nextPageUrl() }}">Older</a>@endif</span>
</div>
@endif
