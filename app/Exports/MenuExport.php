<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

/**
 * FR-05 s/d FR-08: export Excel daftar menu - mengikuti kolom yang sama
 * dengan resources/views/owner/menu/index.blade.php.
 */
class MenuExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithTitle
{
    public function __construct(private Collection $products)
    {
    }

    public function collection(): Collection
    {
        return $this->products;
    }

    /**
     * @return array<int, mixed>
     */
    public function map($product): array
    {
        return [
            $product->name,
            $product->category->name ?? '-',
            (float) $product->price,
            $product->is_active ? 'Aktif' : 'Nonaktif',
        ];
    }

    public function headings(): array
    {
        return ['Nama', 'Kategori', 'Harga', 'Status'];
    }

    public function title(): string
    {
        return 'Menu';
    }
}
