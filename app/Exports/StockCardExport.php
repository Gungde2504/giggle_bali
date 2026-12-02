<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

/**
 * FR-28: export Excel kartu stok 1 bahan - mengikuti kolom yang sama
 * dengan resources/views/warehouse/stock-cards/show.blade.php (tanpa kolom
 * "Bahan" karena kartu stok ini memang untuk satu bahan, bukan ledger
 * semua bahan seperti StockMovementExport).
 */
class StockCardExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithTitle
{
    public function __construct(private Collection $movements)
    {
    }

    public function collection(): Collection
    {
        return $this->movements;
    }

    /**
     * @return array<int, mixed>
     */
    public function map($movement): array
    {
        return [
            $movement->occurred_at->format('d/m/Y H:i'),
            $movement->type->label(),
            (float) $movement->quantity,
            (float) $movement->balance_after,
            $movement->note ?: '-',
        ];
    }

    public function headings(): array
    {
        return ['Waktu', 'Jenis', 'Kuantitas', 'Saldo Setelah', 'Catatan'];
    }

    public function title(): string
    {
        return 'Kartu Stok';
    }
}
