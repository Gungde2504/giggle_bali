<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

/**
 * FR-22: export Excel pemakaian bahan aktual - mengikuti kolom yang sama
 * dengan resources/views/production/ingredient-usages/index.blade.php.
 */
class IngredientUsageExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithTitle
{
    public function __construct(private Collection $usages)
    {
    }

    public function collection(): Collection
    {
        return $this->usages;
    }

    /**
     * @return array<int, mixed>
     */
    public function map($usage): array
    {
        return [
            $usage->ingredient->name,
            (float) $usage->quantity,
            $usage->productionRecord?->product?->name ?? '-',
            $usage->used_at->format('d/m/Y H:i'),
            $usage->notes ?: '-',
        ];
    }

    public function headings(): array
    {
        return ['Bahan', 'Kuantitas', 'Terkait Produksi', 'Waktu', 'Catatan'];
    }

    public function title(): string
    {
        return 'Pemakaian Bahan';
    }
}
