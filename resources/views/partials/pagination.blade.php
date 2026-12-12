@if ($paginator->hasPages())
    <nav class="mt-10 flex flex-wrap items-center justify-center gap-1" role="navigation" aria-label="Halaman">
        @if ($paginator->onFirstPage())
            <span class="border border-neutral-200 px-3 py-2 text-neutral-300">&laquo;</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="border border-neutral-400 px-3 py-2 hover:bg-black hover:text-white">&laquo;</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-2 py-2 text-neutral-400">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="border border-black bg-black px-3 py-2 text-white">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="border border-neutral-400 px-3 py-2 hover:bg-black hover:text-white">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="border border-neutral-400 px-3 py-2 hover:bg-black hover:text-white">&raquo;</a>
        @else
            <span class="border border-neutral-200 px-3 py-2 text-neutral-300">&raquo;</span>
        @endif
    </nav>
@endif
