<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

/**
 * FR-25, FR-26: export Excel data master bahan baku - mengikuti kolom
 * yang sama dengan resources/views/warehouse/ingredients/index.blade.php.
 */
class IngredientExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithTitle
{
    public function __construct(private Collection $ingredients)
    {
    }

    public function collection(): Collection
    {
        return $this->ingredients;
    }

    /**
     * @return array<int, mixed>
     */
    public function map($ingredient): array
    {
        return [
            $ingredient->name,
            $ingredient->category->name ?? '-',
            (float) $ingredient->current_stock,
            (float) $ingredient->minimum_stock,
            $ingredient->expiry_date?->format('d/m/Y') ?? '-',
            $ingredient->is_active ? 'Aktif' : 'Nonaktif',
            $ingredient->current_stock <= $ingredient->minimum_stock ? 'Ya' : 'Tidak',
        ];
    }

    public function headings(): array
    {
        return ['Nama', 'Kategori', 'Stok', 'Batas Minimum', 'Kedaluwarsa', 'Status', 'Stok Rendah'];
    }

    public function title(): string
    {
        return 'Bahan Baku';
    }
}
