<?php

namespace App\Exports;

use App\Exports\Sheets\ArraySheetExport;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * FR-41: export Excel Laporan Persediaan - mengikuti data & kolom yang
 * sama dengan resources/views/reports/inventory.blade.php.
 */
class InventoryReportExport implements Export, WithMultipleSheets
{
    public function __construct(
        private EloquentCollection $lowStock,
        private EloquentCollection $expiring,
        private EloquentCollection $movements,
    ) {
    }

    public function sheets(): array
    {
        return [
            new ArraySheetExport(
                $this->lowStock->map(fn ($ingredient) => [
                    $ingredient->name,
                    $ingredient->category->name ?? '-',
                    (float) $ingredient->current_stock,
                    (float) $ingredient->minimum_stock,
                ])->all(),
                ['Nama', 'Kategori', 'Stok Saat Ini', 'Stok Minimum'],
                'Stok Rendah',
            ),
            new ArraySheetExport(
                $this->expiring->map(fn ($ingredient) => [
                    $ingredient->name,
                    $ingredient->category->name ?? '-',
                    $ingredient->expiry_date->format('d/m/Y'),
                ])->all(),
                ['Nama', 'Kategori', 'Tanggal Kedaluwarsa'],
                'Akan Kedaluwarsa',
            ),
            new ArraySheetExport(
                $this->movements->map(fn ($movement) => [
                    $movement->occurred_at->format('d/m/Y H:i'),
                    $movement->ingredient->name ?? '-',
                    $movement->type->label(),
                    (float) $movement->quantity,
                    (float) $movement->balance_after,
                ])->all(),
                ['Tanggal', 'Bahan', 'Tipe', 'Kuantitas', 'Saldo Akhir'],
                'Pergerakan Stok',
            ),
        ];
    }
}
