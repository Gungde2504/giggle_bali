<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

/**
 * FR-21: export Excel hasil produksi - mengikuti kolom yang sama dengan
 * resources/views/production/records/index.blade.php.
 */
class ProductionRecordExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithTitle
{
    public function __construct(private Collection $records)
    {
    }

    public function collection(): Collection
    {
        return $this->records;
    }

    /**
     * @return array<int, mixed>
     */
    public function map($record): array
    {
        return [
            $record->product->name,
            (float) $record->quantity_produced,
            $record->produced_at->format('d/m/Y H:i'),
            $record->notes ?: '-',
        ];
    }

    public function headings(): array
    {
        return ['Produk', 'Kuantitas Dihasilkan', 'Waktu', 'Catatan'];
    }

    public function title(): string
    {
        return 'Hasil Produksi';
    }
}
