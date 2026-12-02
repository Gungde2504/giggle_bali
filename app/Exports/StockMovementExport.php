<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

/**
 * FR-27: export Excel ledger stok masuk/keluar - mengikuti kolom yang sama
 * dengan resources/views/warehouse/stock-movements/index.blade.php.
 */
class StockMovementExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithTitle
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
            $movement->ingredient->name ?? '-',
            $movement->type->label(),
            (float) $movement->quantity,
            (float) $movement->balance_after,
            $movement->note ?: '-',
        ];
    }

    public function headings(): array
    {
        return ['Waktu', 'Bahan', 'Jenis', 'Kuantitas', 'Saldo Setelah', 'Catatan'];
    }

    public function title(): string
    {
        return 'Pergerakan Stok';
    }
}
