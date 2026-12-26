@props(['items'])
@if($items->hasPages())
<div class="pager">
    <small>{{ $items->firstItem() }}–{{ $items->lastItem() }} of {{ number_format($items->total()) }}</small>
    <div class="actions">
        @if($items->previousPageUrl())<a class="btn" href="{{ $items->previousPageUrl() }}">Previous</a>@endif
        @if($items->nextPageUrl())<a class="btn" href="{{ $items->nextPageUrl() }}">Next</a>@endif
    </div>
</div>
@endif
