@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="flex flex-col items-center gap-3 sm:flex-row sm:justify-between">
        <p class="text-sm text-ink-500">
            @if ($paginator->firstItem())
                Résultats {{ $paginator->firstItem() }} à {{ $paginator->lastItem() }} sur {{ $paginator->total() }}
            @else
                {{ $paginator->count() }} résultat(s)
            @endif
        </p>
        <ul class="flex flex-wrap items-center gap-1">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="flex h-10 w-10 items-center justify-center rounded-full text-ink-300" aria-disabled="true" aria-label="Page précédente"><x-icon name="chevron-left" class="h-4 w-4" /></span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-ink-700 ring-1 ring-ink-100 transition hover:ring-ink-300 hover:text-ink-900" aria-label="Page précédente"><x-icon name="chevron-left" class="h-4 w-4" /></a>
                @endif
            </li>
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="flex h-10 w-8 items-center justify-center text-ink-400">{{ $element }}</span></li>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="flex h-10 min-w-10 items-center justify-center rounded-full bg-ink-900 px-3 text-sm font-semibold text-white">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="flex h-10 min-w-10 items-center justify-center rounded-full bg-white px-3 text-sm text-ink-700 ring-1 ring-ink-100 transition hover:ring-ink-300 hover:text-ink-900" aria-label="Page {{ $page }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach
            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-ink-700 ring-1 ring-ink-100 transition hover:ring-ink-300 hover:text-ink-900" aria-label="Page suivante"><x-icon name="chevron-right" class="h-4 w-4" /></a>
                @else
                    <span class="flex h-10 w-10 items-center justify-center rounded-full text-ink-300" aria-disabled="true" aria-label="Page suivante"><x-icon name="chevron-right" class="h-4 w-4" /></span>
                @endif
            </li>
        </ul>
    </nav>
@endif
