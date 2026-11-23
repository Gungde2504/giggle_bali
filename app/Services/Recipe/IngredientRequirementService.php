<?php

namespace App\Services\Recipe;

use App\Models\Ingredient;
use App\Models\TransactionItem;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * FR-19, ALUR §6, aturan bisnis §8.6-8.7: estimasi kebutuhan bahan
 * dari kuantitas produk terjual x kuantitas bahan pada resep yang
 * berlaku (is_active). Hasilnya murni estimasi teoritis - TIDAK
 * memotong stok dan tidak sama dengan pemakaian aktual (§8.7).
 * Pencatatan pemakaian aktual ada di modul Produksi (FR-22),
 * dan satu-satunya titik pengurangan stok ada di StockService.
 */
class IngredientRequirementService
{
    /**
     * @return Collection<int, array{ingredient: Ingredient, required_quantity: float}>
     */
    public function estimate(?Carbon $from = null, ?Carbon $to = null): Collection
    {
        $query = TransactionItem::query()->with(['product.recipes.items']);

        if ($from !== null) {
            $query->whereHas('transaction', fn ($q) => $q->where('transacted_at', '>=', $from));
        }

        if ($to !== null) {
            $query->whereHas('transaction', fn ($q) => $q->where('transacted_at', '<=', $to));
        }

        $requirements = [];

        foreach ($query->get() as $transactionItem) {
            $activeRecipe = $transactionItem->product->recipes->firstWhere('is_active', true);

            if ($activeRecipe === null) {
                // Produk belum punya resep aktif - tidak bisa diestimasi, bukan error.
                continue;
            }

            foreach ($activeRecipe->items as $recipeItem) {
                $requirements[$recipeItem->ingredient_id] ??= 0;
                $requirements[$recipeItem->ingredient_id] += $recipeItem->quantity * $transactionItem->quantity;
            }
        }

        if (empty($requirements)) {
            return collect();
        }

        $ingredients = Ingredient::whereIn('id', array_keys($requirements))->get()->keyBy('id');

        return collect($requirements)
            ->map(fn ($quantity, $ingredientId) => [
                'ingredient' => $ingredients->get($ingredientId),
                'required_quantity' => round((float) $quantity, 3),
            ])
            ->values();
    }
}