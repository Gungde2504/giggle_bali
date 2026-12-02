<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

/**
 * PENYESUAIAN-TA.md Bagian 4: export Excel laporan rekonsiliasi - mengikuti
 * kolom yang sama dengan resources/views/reports/reconciliation.blade.php.
 */
class ReconciliationReportExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithTitle
{
    public function __construct(private Collection $rows)
    {
    }

    public function collection(): Collection
    {
        return $this->rows;
    }

    /**
     * @return array<int, mixed>
     */
    public function map($row): array
    {
        return [
            $row['ingredient']->name,
            (float) $row['estimated_quantity'],
            (float) $row['actual_quantity'],
            (float) $row['difference'],
            $row['difference_percent'],
        ];
    }

    public function headings(): array
    {
        return ['Bahan', 'Estimasi', 'Aktual', 'Selisih', '% Selisih'];
    }

    public function title(): string
    {
        return 'Rekonsiliasi Bahan';
    }
}
