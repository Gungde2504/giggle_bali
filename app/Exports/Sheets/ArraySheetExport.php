<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

/**
 * Sheet generik untuk laporan multi-sheet (Penjualan, Persediaan) - satu
 * sheet = satu array data mentah + judul kolom, dipakai lewat
 * WithMultipleSheets supaya tidak perlu kelas sheet terpisah per laporan.
 */
class ArraySheetExport implements FromArray, ShouldAutoSize, WithHeadings, WithTitle
{
    /**
     * @param array<int, array<int, mixed>> $rows
     * @param array<int, string> $headings
     */
    public function __construct(
        private array $rows,
        private array $headings,
        private string $title,
    ) {
    }

    public function array(): array
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return $this->headings;
    }

    public function title(): string
    {
        return $this->title;
    }
}
