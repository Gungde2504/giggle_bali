<?php

namespace App\Services\Inventory;

use App\Enums\StockMovementType;
use App\Models\Ingredient;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Satu titik perubahan stok bahan baku (aturan bisnis §8.8). Jangan
 * duplikasi logika perubahan stok di controller/service lain - selalu
 * lewat sini.
 */
class StockService
{
    /**
     * FR-22, FR-23: pemakaian bahan aktual & waste bahan baku.
     *
     * @param Model|null $reference Baris sumber pergerakan (IngredientUsage/WasteRecord).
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

            // FR-32, ALUR §10 langkah 4: cegah stok negatif.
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

    /**
     * FR-36, aturan bisnis §8.9: stok bertambah sesuai jumlah yang
     * BENAR-BENAR diterima (dipanggil dari GoodsReceiptService).
     *
     * @param Model|null $reference Baris sumber pergerakan (PurchaseOrderItem).
     */
    public function increase(
        Ingredient $ingredient,
        float $quantity,
        ?Model $reference,
        ?int $recordedBy,
        ?string $note = null,
    ): StockMovement {
        return DB::transaction(function () use ($ingredient, $quantity, $reference, $recordedBy, $note) {
            $ingredient->refresh();

            $balanceAfter = $ingredient->current_stock + $quantity;
            $ingredient->update(['current_stock' => $balanceAfter]);

            return StockMovement::create([
                'ingredient_id' => $ingredient->id,
                'type' => StockMovementType::In,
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

    /**
     * FR-29: penyesuaian stok dari stock opname - set stok sistem ke
     * hasil hitung fisik. Selisih (naik/turun) dicatat sebagai satu
     * baris stock_movements bertipe 'adjustment'.
     *
     * @param Model|null $reference Baris StockOpnameItem sumber penyesuaian.
     */
    public function adjust(
        Ingredient $ingredient,
        float $physicalQuantity,
        ?Model $reference,
        ?int $recordedBy,
        ?string $note = null,
    ): StockMovement {
        return DB::transaction(function () use ($ingredient, $physicalQuantity, $reference, $recordedBy, $note) {
            $ingredient->refresh();

            // FR-32: hasil opname tidak boleh negatif.
            if ($physicalQuantity < 0) {
                throw ValidationException::withMessages([
                    'physical_quantity' => 'Stok hasil opname tidak boleh negatif.',
                ]);
            }

            $difference = round($physicalQuantity - (float) $ingredient->current_stock, 3);

            $ingredient->update(['current_stock' => $physicalQuantity]);

            return StockMovement::create([
                'ingredient_id' => $ingredient->id,
                'type' => StockMovementType::Adjustment,
                'quantity' => $difference,
                'balance_after' => $physicalQuantity,
                'reference_type' => $reference?->getMorphClass(),
                'reference_id' => $reference?->getKey(),
                'recorded_by' => $recordedBy,
                'note' => $note,
                'occurred_at' => now(),
            ]);
        });
    }
}