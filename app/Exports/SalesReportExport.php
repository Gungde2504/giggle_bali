<?php

namespace App\Exports;

use App\Exports\Sheets\ArraySheetExport;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * FR-38-40: export Excel Laporan Penjualan - mengikuti data & kolom yang
 * sama dengan resources/views/reports/sales.blade.php (bukan data baru).
 */
class SalesReportExport implements Export, WithMultipleSheets
{
    /**
     * @param array{transaction_count: int, total_revenue: float} $summary
     */
    public function __construct(
        private array $summary,
        private Collection $byPeriod,
        private Collection $topProducts,
    ) {
    }

    public function sheets(): array
    {
        return [
            new ArraySheetExport(
                [['Jumlah Transaksi', $this->summary['transaction_count']], ['Total Pendapatan', $this->summary['total_revenue']]],
                ['Metrik', 'Nilai'],
                'Ringkasan',
            ),
            new ArraySheetExport(
                $this->byPeriod->map(fn ($row) => [
                    Carbon::parse($row->date)->format('d/m/Y'),
                    (int) $row->transaction_count,
                    (float) $row->total_revenue,
                ])->all(),
                ['Tanggal', 'Jumlah Transaksi', 'Total Pendapatan'],
                'Penjualan per Hari',
            ),
            new ArraySheetExport(
                $this->topProducts->map(fn ($item) => [
                    $item->product->name ?? '-',
                    (float) $item->total_quantity,
                    (float) $item->total_revenue,
                ])->all(),
                ['Produk', 'Kuantitas Terjual', 'Total Pendapatan'],
                'Produk Terlaris',
            ),
        ];
    }
}
