<?php

namespace App\Services\Production;

use App\Models\IngredientUsage;
use App\Models\ProductionRecord;
use App\Models\WasteRecord;
use Illuminate\Support\Carbon;

/**
 * FR-42: laporan produksi, pemakaian bahan, dan waste dalam satu periode.
 */
class ProductionReportService
{
    /**
     * @return array{total_quantity_produced: float, total_ingredient_usage_quantity: float, total_waste_quantity: float}
     */
    public function summary(Carbon $from, Carbon $to): array
    {
        return [
            'total_quantity_produced' => (float) ProductionRecord::whereBetween('produced_at', [$from, $to])->sum('quantity_produced'),
            'total_ingredient_usage_quantity' => (float) IngredientUsage::whereBetween('used_at', [$from, $to])->sum('quantity'),
            'total_waste_quantity' => (float) WasteRecord::whereBetween('wasted_at', [$from, $to])->sum('quantity'),
        ];
    }
}