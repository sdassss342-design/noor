@if ($paginator->hasPages())
  <div class="pagination-wrap">
    <div class="pagination-info">
      @if ($paginator->total() > 0)
        عرض {{ $paginator->firstItem() }} إلى {{ $paginator->lastItem() }} من {{ $paginator->total() }} نتيجة
      @endif
    </div>

    <nav class="pagination-nav" role="navigation" aria-label="Pagination">
      {{-- Previous --}}
      @if ($paginator->onFirstPage())
        <span class="page-btn disabled">&laquo; السابق</span>
      @else
        <a href="{{ $paginator->previousPageUrl() }}" class="page-btn">&laquo; السابق</a>
      @endif

      {{-- Page numbers (only for full paginator, not simplePaginate) --}}
      @if (method_exists($paginator, 'getUrlRange'))
        @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
          @if ($page == $paginator->currentPage())
            <span class="page-btn active">{{ $page }}</span>
          @else
            <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
          @endif
        @endforeach
      @endif

      {{-- Next --}}
      @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" class="page-btn">التالي &raquo;</a>
      @else
        <span class="page-btn disabled">التالي &raquo;</span>
      @endif
    </nav>
  </div>
@endif