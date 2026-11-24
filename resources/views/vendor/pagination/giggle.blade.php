@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-subtle">
            Menampilkan <span class="font-medium text-ink">{{ $paginator->firstItem() ?? 0 }}</span>
            sampai <span class="font-medium text-ink">{{ $paginator->lastItem() ?? 0 }}</span>
            dari <span class="font-medium text-ink">{{ $paginator->total() }}</span> data
        </p>

        <div class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="focus-ring flex h-9 w-9 items-center justify-center rounded-lg text-subtle opacity-50" aria-disabled="true" aria-label="Sebelumnya">
                    <x-icon name="chevron-down" class="h-4 w-4 rotate-90" />
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="focus-ring flex h-9 w-9 items-center justify-center rounded-lg text-subtle hover:bg-page hover:text-ink" aria-label="Sebelumnya">
                    <x-icon name="chevron-down" class="h-4 w-4 rotate-90" />
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="flex h-9 w-9 items-center justify-center text-sm text-subtle">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-primary text-sm font-semibold text-white shadow-glow-sm">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="focus-ring flex h-9 w-9 items-center justify-center rounded-lg text-sm font-medium text-subtle hover:bg-page hover:text-ink">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="focus-ring flex h-9 w-9 items-center justify-center rounded-lg text-subtle hover:bg-page hover:text-ink" aria-label="Berikutnya">
                    <x-icon name="chevron-down" class="h-4 w-4 -rotate-90" />
                </a>
            @else
                <span class="focus-ring flex h-9 w-9 items-center justify-center rounded-lg text-subtle opacity-50" aria-disabled="true" aria-label="Berikutnya">
                    <x-icon name="chevron-down" class="h-4 w-4 -rotate-90" />
                </span>
            @endif
        </div>
    </nav>
@endif
