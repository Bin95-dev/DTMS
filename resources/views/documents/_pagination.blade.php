@php
$currentPage = $documents->currentPage();
$lastPage = $documents->lastPage();
@endphp

@if ($documents->onFirstPage())
    <li class="page-item disabled" aria-disabled="true">
        <span class="page-link">&laquo; Previous</span>
    </li>
@else
    <li class="page-item">
        <a class="page-link" href="{{ $documents->previousPageUrl() }}&per_page={{ request('per_page') }}" rel="prev">&laquo; Previous</a>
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
            <a class="page-link" href="{{ $documents->url($page) }}&per_page={{ request('per_page') }}">{{ $page }}</a>
        </li>
    @endif
@endfor

<!-- Next Page Link -->
@if ($documents->hasMorePages())
    <li class="page-item">
        <a class="page-link" href="{{ $documents->nextPageUrl() }}&per_page={{ request('per_page') }}" rel="next">Next &raquo;</a>
    </li>
@else
    <li class="page-item disabled" aria-disabled="true">
        <span class="page-link">Next &raquo;</span>
    </li>
@endif