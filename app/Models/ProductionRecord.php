<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['production_plan_id', 'product_id', 'quantity_produced', 'produced_at', 'recorded_by', 'notes'])]
class ProductionRecord extends Model
{
    protected function casts(): array
    {
        return [
            'quantity_produced' => 'decimal:2',
            'produced_at' => 'datetime',
        ];
    }

    public function productionPlan(): BelongsTo
    {
        return $this->belongsTo(ProductionPlan::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function ingredientUsages(): HasMany
    {
        return $this->hasMany(IngredientUsage::class);
    }

    public function wasteRecords(): HasMany
    {
        return $this->hasMany(WasteRecord::class);
    }
}
