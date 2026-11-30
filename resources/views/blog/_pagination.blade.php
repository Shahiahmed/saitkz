{{-- Минимальная пагинация «назад / вперёд» в стиле сайта вместо
     Tailwind-шаблона Laravel: Tailwind на публичной части не подключён. --}}
@if ($paginator->hasPages())
  <nav class="pager" aria-label="Беттер">
    @if ($paginator->onFirstPage())
      <span></span>
    @else
      <a class="btn btn-subtle" href="{{ $paginator->previousPageUrl() }}" rel="prev">← Алдыңғы</a>
    @endif
    <span class="meta">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
    @if ($paginator->hasMorePages())
      <a class="btn btn-subtle" href="{{ $paginator->nextPageUrl() }}" rel="next">Келесі →</a>
    @else
      <span></span>
    @endif
  </nav>
@endif
