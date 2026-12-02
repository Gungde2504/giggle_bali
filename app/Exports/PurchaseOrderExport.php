<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

/**
 * FR-34: export Excel daftar PO - mengikuti kolom yang sama dengan
 * resources/views/warehouse/purchase-orders/index.blade.php.
 */
class PurchaseOrderExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithTitle
{
    public function __construct(private Collection $purchaseOrders)
    {
    }

    public function collection(): Collection
    {
        return $this->purchaseOrders;
    }

    /**
     * @return array<int, mixed>
     */
    public function map($purchaseOrder): array
    {
        return [
            $purchaseOrder->po_number,
            $purchaseOrder->supplier->name,
            $purchaseOrder->order_date->format('d/m/Y'),
            $purchaseOrder->items->count(),
            (float) $purchaseOrder->items->sum('subtotal'),
            $purchaseOrder->status->label(),
        ];
    }

    public function headings(): array
    {
        return ['No. PO', 'Pemasok', 'Tanggal', 'Jumlah Item', 'Total', 'Status'];
    }

    public function title(): string
    {
        return 'Pembelian';
    }
}
