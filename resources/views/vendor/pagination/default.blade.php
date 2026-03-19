<ul class="pagination center">

    {{-- Previous --}}
    @if ($paginator->onFirstPage())
        <li class="disabled">
            <a href="#!">
                <i class="material-icons">chevron_left</i>
            </a>
        </li>
    @else
        <li>
            <a href="{{ $paginator->previousPageUrl() }}">
                <i class="material-icons">chevron_left</i>
            </a>
        </li>
    @endif

    {{-- Pages --}}
    @foreach ($elements as $element)
        @if (is_string($element))
            <li class="disabled"><a href="#!">{{ $element }}</a></li>
        @endif

        @if (is_array($element))
            @foreach ($element as $page => $url)
                <li class="{{ $page == $paginator->currentPage() ? 'active' : '' }}">
                    <a href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach
        @endif
    @endforeach

    {{-- Next --}}
    @if ($paginator->hasMorePages())
        <li>
            <a href="{{ $paginator->nextPageUrl() }}">
                <i class="material-icons">chevron_right</i>
            </a>
        </li>
    @else
        <li class="disabled">
            <a href="#!">
                <i class="material-icons">chevron_right</i>
            </a>
        </li>
    @endif

</ul>