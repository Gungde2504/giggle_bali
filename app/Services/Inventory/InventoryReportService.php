<?php

namespace App\Services\Inventory;

use App\Models\Ingredient;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Carbon;

/**
 * FR-41, ALUR §12: laporan stok, pergerakan bahan, peringatan stok
 * minimum dan kedaluwarsa.
 */
class InventoryReportService
{
    public function lowStockIngredients(): EloquentCollection
    {
        return Ingredient::active()->lowStock()->with(['unit', 'category'])->orderBy('name')->get();
    }

    public function expiringIngredients(int $daysAhead = 7): EloquentCollection
    {
        return Ingredient::active()
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<=', now()->addDays($daysAhead))
            ->with(['unit', 'category'])
            ->orderBy('expiry_date')
            ->get();
    }

    public function movements(Carbon $from, Carbon $to): EloquentCollection
    {
        return StockMovement::with('ingredient')
            ->whereBetween('occurred_at', [$from, $to])
            ->orderByDesc('occurred_at')
            ->get();
    }
}