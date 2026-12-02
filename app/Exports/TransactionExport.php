<?php

namespace App\Exports;

use App\Models\Transaction;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

/**
 * FR-14: export Excel daftar transaksi - mengikuti kolom yang sama dengan
 * resources/views/owner/transactions/index.blade.php (level transaksi,
 * bukan rincian item - itu hanya ada di modal detail).
 */
class TransactionExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithTitle
{
    public function __construct(private Collection $transactions)
    {
    }

    public function collection(): Collection
    {
        return $this->transactions;
    }

    /**
     * @return array<int, mixed>
     */
    public function map($transaction): array
    {
        return [
            $transaction->transaction_code,
            $transaction->transacted_at->format('d/m/Y H:i'),
            $transaction->items->sum('quantity'),
            (float) $transaction->total,
        ];
    }

    public function headings(): array
    {
        return ['No. Transaksi', 'Waktu', 'Jumlah Item', 'Total'];
    }

    public function title(): string
    {
        return 'Transaksi';
    }
}
