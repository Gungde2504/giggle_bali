@props(['pdfUrl' => null, 'excelUrl' => null])

<div class="flex items-center gap-2">
    @if ($pdfUrl)
        <a
            href="{{ $pdfUrl }}"
            class="focus-ring inline-flex items-center gap-1.5 rounded-lg border border-line bg-surface px-3 py-2 text-sm font-medium text-ink shadow-card transition-all duration-150 hover:border-brand/30 hover:bg-page hover:shadow-glow-sm active:scale-95"
        >
            <x-icon name="document-text" class="h-4 w-4 text-danger" />
            Export PDF
        </a>
    @endif
    @if ($excelUrl)
        <a
            href="{{ $excelUrl }}"
            class="focus-ring inline-flex items-center gap-1.5 rounded-lg border border-line bg-surface px-3 py-2 text-sm font-medium text-ink shadow-card transition-all duration-150 hover:border-brand/30 hover:bg-page hover:shadow-glow-sm active:scale-95"
        >
            <x-icon name="table-cells" class="h-4 w-4 text-success" />
            Export Excel
        </a>
    @endif
</div>
