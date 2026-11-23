<?php

namespace App\Services\Inventory;

use App\Enums\StockMovementType;
use App\Models\Ingredient;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Satu titik pengurangan/penambahan stok bahan baku (aturan bisnis §8.8).
 * Jangan duplikasi logika perubahan stok di controller/service lain -
 * selalu lewat sini.
 *
 * Catatan: method increase() (pembelian, FR-35-36) dan adjust()
 * (stock opname, FR-29) ditambahkan di modul Persediaan & Stok.
 * reduce() dibangun lebih dulu di modul Produksi karena ingredient_usages
 * dan waste_records (FR-22, FR-23) butuh titik pengurangan stok ini.
 */
class StockService
{
    /**
     * @param Model|null $reference Baris sumber pergerakan (IngredientUsage/WasteRecord),
     *                               disimpan sebagai reference_type/reference_id (polymorphic).
     */
    public function reduce(
        Ingredient $ingredient,
        float $quantity,
        StockMovementType $type,
        ?Model $reference,
        ?int $recordedBy,
        ?string $note = null,
    ): StockMovement {
        return DB::transaction(function () use ($ingredient, $quantity, $type, $reference, $recordedBy, $note) {
            $ingredient->refresh();

            // ALUR §10 langkah 4: validasi ketersediaan stok sebelum memotong.
            if ($ingredient->current_stock < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok {$ingredient->name} tidak cukup (tersedia {$ingredient->current_stock}, dibutuhkan {$quantity}).",
                ]);
            }

            $balanceAfter = $ingredient->current_stock - $quantity;
            $ingredient->update(['current_stock' => $balanceAfter]);

            return StockMovement::create([
                'ingredient_id' => $ingredient->id,
                'type' => $type,
                'quantity' => $quantity,
                'balance_after' => $balanceAfter,
                'reference_type' => $reference?->getMorphClass(),
                'reference_id' => $reference?->getKey(),
                'recorded_by' => $recordedBy,
                'note' => $note,
                'occurred_at' => now(),
            ]);
        });
    }
}