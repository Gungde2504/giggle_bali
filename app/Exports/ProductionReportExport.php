<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

/**
 * FR-42: export Excel Laporan Produksi - mengikuti data & kolom yang sama
 * dengan resources/views/reports/production.blade.php (3 metrik ringkasan,
 * tidak ada detail baris karena ProductionReportService::summary() memang
 * hanya menghasilkan agregat).
 */
class ProductionReportExport implements FromArray, ShouldAutoSize, WithHeadings
{
    /**
     * @param array{total_quantity_produced: float, total_ingredient_usage_quantity: float, total_waste_quantity: float} $summary
     */
    public function __construct(private array $summary)
    {
    }

    public function array(): array
    {
        return [
            ['Total Diproduksi', $this->summary['total_quantity_produced']],
            ['Total Pemakaian Bahan', $this->summary['total_ingredient_usage_quantity']],
            ['Total Waste', $this->summary['total_waste_quantity']],
        ];
    }

    public function headings(): array
    {
        return ['Metrik', 'Nilai'];
    }
}
