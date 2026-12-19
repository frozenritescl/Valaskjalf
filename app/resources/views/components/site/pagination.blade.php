@if ($paginator->hasPages())
    <nav aria-label="Paginación" class="flex flex-wrap items-center justify-center gap-1.5">
        @if ($paginator->onFirstPage())
            <span class="chip opacity-40" aria-disabled="true">‹ ANTERIOR</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="chip">‹ ANTERIOR</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-2 text-muted">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    <a href="{{ $url }}" class="chip" @if ($page == $paginator->currentPage()) aria-current="true" @endif>{{ $page }}</a>
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="chip">SIGUIENTE ›</a>
        @else
            <span class="chip opacity-40" aria-disabled="true">SIGUIENTE ›</span>
        @endif
    </nav>
@endif
