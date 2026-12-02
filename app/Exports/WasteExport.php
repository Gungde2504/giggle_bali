<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

/**
 * FR-23: export Excel catatan waste - mengikuti kolom yang sama dengan
 * resources/views/production/waste/index.blade.php.
 */
class WasteExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithTitle
{
    public function __construct(private Collection $wasteRecords)
    {
    }

    public function collection(): Collection
    {
        return $this->wasteRecords;
    }

    /**
     * @return array<int, mixed>
     */
    public function map($waste): array
    {
        return [
            $waste->ingredient_id ? 'Bahan Baku' : 'Produk Jadi',
            $waste->ingredient->name ?? $waste->product->name ?? '-',
            (float) $waste->quantity,
            $waste->reason,
            $waste->wasted_at->format('d/m/Y H:i'),
        ];
    }

    public function headings(): array
    {
        return ['Jenis', 'Nama', 'Kuantitas', 'Alasan', 'Waktu'];
    }

    public function title(): string
    {
        return 'Waste';
    }
}
