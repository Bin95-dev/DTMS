@php
$currentPage = $incoming->currentPage();
$lastPage = $incoming->lastPage();
@endphp

@if ($incoming->onFirstPage())
    <li class="page-item disabled" aria-disabled="true">
        <span class="page-link">&laquo; Previous</span>
    </li>
@else
    <li class="page-item">
        <a class="page-link" href="{{ $incoming->previousPageUrl() }}&per_page={{ request('per_page') }}" rel="prev">&laquo; Previous</a>
    </li>
@endif

<!-- Pagination Links -->
@for ($page = 1; $page <= $lastPage; $page++)
    @if ($page == $currentPage)
        <li class="page-item active" aria-current="page">
            <span class="page-link">{{ $page }}</span>
        </li>
    @else
        <li class="page-item">
            <a class="page-link" href="{{ $incoming->url($page) }}&per_page={{ request('per_page') }}">{{ $page }}</a>
        </li>
    @endif
@endfor

<!-- Next Page Link -->
@if ($incoming->hasMorePages())
    <li class="page-item">
        <a class="page-link" href="{{ $incoming->nextPageUrl() }}&per_page={{ request('per_page') }}" rel="next">Next &raquo;</a>
    </li>
@else
    <li class="page-item disabled" aria-disabled="true">
        <span class="page-link">Next &raquo;</span>
    </li>
@endif