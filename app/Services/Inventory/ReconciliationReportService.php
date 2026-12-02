<?php

namespace App\Services\Inventory;

use App\Models\Ingredient;
use App\Models\IngredientUsage;
use App\Services\Recipe\IngredientRequirementService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Laporan rekonsiliasi: representasi konkret dari aturan bisnis §8.7
 * (estimasi kebutuhan bahan dari resep BERBEDA dari pemakaian aktual).
 * Membandingkan, per bahan dalam satu periode, estimasi dari
 * IngredientRequirementService (resep x transaksi simulasi) terhadap
 * total IngredientUsage yang benar-benar dicatat Staff Produksi.
 */
class ReconciliationReportService
{
    public function __construct(private IngredientRequirementService $ingredientRequirementService)
    {
    }

    /**
     * @return Collection<int, array{ingredient: Ingredient, estimated_quantity: float, actual_quantity: float, difference: float, difference_percent: float|null}>
     */
    public function compare(Carbon $from, Carbon $to): Collection
    {
        $estimated = $this->ingredientRequirementService->estimate($from, $to)
            ->mapWithKeys(fn ($row) => [$row['ingredient']->id => $row['required_quantity']]);

        $actual = IngredientUsage::whereBetween('used_at', [$from, $to])
            ->groupBy('ingredient_id')
            ->selectRaw('ingredient_id, SUM(quantity) as total_quantity')
            ->pluck('total_quantity', 'ingredient_id')
            ->map(fn ($quantity) => (float) $quantity);

        $ingredientIds = $estimated->keys()->merge($actual->keys())->unique();

        if ($ingredientIds->isEmpty()) {
            return collect();
        }

        $ingredients = Ingredient::whereIn('id', $ingredientIds)->get()->keyBy('id');

        return $ingredientIds
            ->map(function ($ingredientId) use ($estimated, $actual, $ingredients) {
                $estimatedQuantity = round((float) ($estimated[$ingredientId] ?? 0), 3);
                $actualQuantity = round((float) ($actual[$ingredientId] ?? 0), 3);
                $difference = round($estimatedQuantity - $actualQuantity, 3);

                return [
                    'ingredient' => $ingredients->get($ingredientId),
                    'estimated_quantity' => $estimatedQuantity,
                    'actual_quantity' => $actualQuantity,
                    'difference' => $difference,
                    'difference_percent' => $estimatedQuantity > 0 ? round(($difference / $estimatedQuantity) * 100, 1) : null,
                ];
            })
            ->sortBy(fn ($row) => $row['ingredient']->name)
            ->values();
    }
}
