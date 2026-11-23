<?php

namespace App\Services\Sales;

use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * FR-38, FR-39, FR-40: ringkasan penjualan, laporan per periode,
 * produk terlaris. Menghitung dari transaksi (simulasi maupun aktual,
 * ALUR §13 tidak membedakan sumber untuk ringkasan Owner).
 */
class SalesReportService
{
    /**
     * @return array{transaction_count: int, total_revenue: float}
     */
    public function summary(Carbon $from, Carbon $to): array
    {
        $query = Transaction::whereBetween('transacted_at', [$from, $to]);

        return [
            'transaction_count' => (clone $query)->count(),
            'total_revenue' => (float) (clone $query)->sum('total'),
        ];
    }

    /**
     * FR-39: laporan penjualan per hari dalam rentang periode.
     */
    public function byPeriod(Carbon $from, Carbon $to): Collection
    {
        return Transaction::whereBetween('transacted_at', [$from, $to])
            ->selectRaw('DATE(transacted_at) as date, COUNT(*) as transaction_count, SUM(total) as total_revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    /**
     * FR-40: produk terlaris berdasarkan kuantitas terjual.
     */
    public function topProducts(Carbon $from, Carbon $to, int $limit = 5): Collection
    {
        return TransactionItem::query()
            ->whereHas('transaction', fn ($q) => $q->whereBetween('transacted_at', [$from, $to]))
            ->selectRaw('product_id, SUM(quantity) as total_quantity, SUM(subtotal) as total_revenue')
            ->groupBy('product_id')
            ->orderByDesc('total_quantity')
            ->with('product')
            ->limit($limit)
            ->get();
    }
}