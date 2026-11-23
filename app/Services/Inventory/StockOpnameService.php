<?php

namespace App\Services\Inventory;

use App\Models\Ingredient;
use App\Models\StockOpname;
use Illuminate\Support\Facades\DB;

/**
 * FR-29, aturan bisnis §8.10: stok opname langsung disimpan tanpa
 * approval (keputusan Tahap 2 §4) - alasan & user tetap wajib dicatat.
 */
class StockOpnameService
{
    public function __construct(private StockService $stockService)
    {
    }

    /**
     * @param array<int, array{ingredient_id: int, physical_quantity: float, reason?: string|null}> $items
     */
    public function record(array $items, int $performedBy, ?string $notes = null): StockOpname
    {
        return DB::transaction(function () use ($items, $performedBy, $notes) {
            $opname = StockOpname::create([
                'opname_date' => now()->toDateString(),
                'performed_by' => $performedBy,
                'notes' => $notes,
            ]);

            foreach ($items as $item) {
                $ingredient = Ingredient::findOrFail($item['ingredient_id']);
                $systemQuantity = (float) $ingredient->current_stock;
                $physicalQuantity = (float) $item['physical_quantity'];
                $difference = round($physicalQuantity - $systemQuantity, 3);
                $reason = $item['reason'] ?? null;

                $opnameItem = $opname->items()->create([
                    'ingredient_id' => $ingredient->id,
                    'system_quantity' => $systemQuantity,
                    'physical_quantity' => $physicalQuantity,
                    'difference' => $difference,
                    'reason' => $reason,
                ]);

                if ($difference !== 0.0) {
                    $this->stockService->adjust($ingredient, $physicalQuantity, $opnameItem, $performedBy, $reason);
                }
            }

            return $opname;
        });
    }
}