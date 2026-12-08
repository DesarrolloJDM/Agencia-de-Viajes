@if ($paginator->hasPages())
    <nav class="vs-pagination pt-lg-2" aria-label="{{ $paginationLabel ?? 'Paginación de ofertas' }}">
        <ul>
            @if (! $paginator->onFirstPage())
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Página anterior">
                        <i class="fas fa-chevron-left" aria-hidden="true"></i>
                    </a>
                </li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span>{{ $element }}</span></li>
                @else
                    @foreach ($element as $page => $url)
                        <li @class(['active' => $page === $paginator->currentPage()])>
                            <a href="{{ $url }}"
                               @if ($page === $paginator->currentPage()) aria-current="page" @endif>
                                {{ $page }}
                            </a>
                        </li>
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Página siguiente">
                        <i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </a>
                </li>
            @endif
        </ul>
    </nav>
@endif