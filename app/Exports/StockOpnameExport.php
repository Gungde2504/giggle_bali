<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

/**
 * FR-29: export Excel daftar stock opname - mengikuti kolom yang sama
 * dengan resources/views/warehouse/stock-opnames/index.blade.php (level
 * opname, bukan rincian item per bahan - itu hanya ada di form input).
 */
class StockOpnameExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithTitle
{
    public function __construct(private Collection $opnames)
    {
    }

    public function collection(): Collection
    {
        return $this->opnames;
    }

    /**
     * @return array<int, mixed>
     */
    public function map($opname): array
    {
        $differingCount = $opname->items->filter(fn ($item) => (float) $item->difference !== 0.0)->count();

        return [
            $opname->opname_date->format('d/m/Y'),
            $opname->performer->name ?? '-',
            $opname->items->count(),
            $differingCount,
            $opname->notes ?: '-',
        ];
    }

    public function headings(): array
    {
        return ['Tanggal', 'Dilakukan Oleh', 'Jumlah Item', 'Item Berbeda', 'Catatan'];
    }

    public function title(): string
    {
        return 'Stock Opname';
    }
}
