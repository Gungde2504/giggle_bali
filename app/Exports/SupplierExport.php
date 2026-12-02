<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

/**
 * FR-33: export Excel data pemasok - mengikuti kolom yang sama dengan
 * resources/views/warehouse/suppliers/index.blade.php.
 */
class SupplierExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithTitle
{
    public function __construct(private Collection $suppliers)
    {
    }

    public function collection(): Collection
    {
        return $this->suppliers;
    }

    /**
     * @return array<int, mixed>
     */
    public function map($supplier): array
    {
        return [
            $supplier->name,
            $supplier->contact_person ?: '-',
            $supplier->phone ?: '-',
            $supplier->email ?: '-',
        ];
    }

    public function headings(): array
    {
        return ['Nama', 'Kontak', 'Telepon', 'Email'];
    }

    public function title(): string
    {
        return 'Pemasok';
    }
}
