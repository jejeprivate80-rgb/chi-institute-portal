@if ($paginator->hasPages())
<nav class="pager" role="navigation" aria-label="ترقيم الصفحات">
  <div class="pager-info">عرض {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} من {{ $paginator->total() }}</div>
  <ul class="pager-list">
    @if ($paginator->onFirstPage())
      <li class="pg dis"><span>السابق</span></li>
    @else
      <li class="pg"><a href="{{ $paginator->previousPageUrl() }}" rel="prev">السابق</a></li>
    @endif
    @foreach ($elements as $element)
      @if (is_string($element))
        <li class="pg dots"><span>{{ $element }}</span></li>
      @endif
      @if (is_array($element))
        @foreach ($element as $page => $url)
          @if ($page == $paginator->currentPage())
            <li class="pg on"><span>{{ $page }}</span></li>
          @else
            <li class="pg"><a href="{{ $url }}">{{ $page }}</a></li>
          @endif
        @endforeach
      @endif
    @endforeach
    @if ($paginator->hasMorePages())
      <li class="pg"><a href="{{ $paginator->nextPageUrl() }}" rel="next">التالي</a></li>
    @else
      <li class="pg dis"><span>التالي</span></li>
    @endif
  </ul>
</nav>
@endif
