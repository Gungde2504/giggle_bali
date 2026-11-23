<?php

namespace App\Services\Inventory;

use App\Models\Ingredient;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Collection;

/**
 * FR-28: kartu stok per bahan - riwayat pergerakan stok terurut waktu.
 */
class StockCardService
{
    public function getCard(Ingredient $ingredient): Collection
    {
        return StockMovement::where('ingredient_id', $ingredient->id)
            ->orderBy('occurred_at')
            ->get();
    }
}