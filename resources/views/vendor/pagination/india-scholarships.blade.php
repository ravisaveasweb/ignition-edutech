
@if ($paginator->hasPages())
    @php
        $visiblePages = 5;

        $startPage = min(
            $paginator->currentPage(),
            max(1, $paginator->lastPage() - $visiblePages + 1)
        );

        $endPage = min(
            $startPage + $visiblePages - 1,
            $paginator->lastPage()
        );
    @endphp

    <nav aria-label="Scholarship pagination">
        <ul class="pagination">

            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">‹ Previous</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}">
                        ‹ Previous
                    </a>
                </li>
            @endif

            {{-- Five Visible Pages --}}
            @for ($page = $startPage; $page <= $endPage; $page++)
                @if ($page == $paginator->currentPage())
                    <li class="page-item active" aria-current="page">
                        <span class="page-link">{{ $page }}</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->url($page) }}">
                            {{ $page }}
                        </a>
                    </li>
                @endif
            @endfor

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}">
                        Next ›
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link">Next ›</span>
                </li>
            @endif

        </ul>
    </nav>
@endif
