@if ($paginator->hasPages())
    @php
        $item = 'inline-flex min-h-11 min-w-11 items-center justify-center rounded-control border px-3 text-sm font-semibold';
    @endphp
    <nav aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-center gap-2">
        @if ($paginator->onFirstPage())
            <span class="{{ $item }} cursor-not-allowed border-border bg-surface-muted text-ink-muted" aria-disabled="true">Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $item }} border-border-strong bg-surface text-ink hover:bg-surface-muted">Sebelumnya</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-1 text-ink-muted" aria-hidden="true">{{ $element }}</span>
            @else
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="{{ $item }} border-brand-blue bg-brand-blue-soft text-brand-blue" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="{{ $item }} border-border-strong bg-surface text-ink hover:bg-surface-muted" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $item }} border-border-strong bg-surface text-ink hover:bg-surface-muted">Berikutnya</a>
        @else
            <span class="{{ $item }} cursor-not-allowed border-border bg-surface-muted text-ink-muted" aria-disabled="true">Berikutnya</span>
        @endif
    </nav>
@endif
