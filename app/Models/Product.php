<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['category_id', 'name', 'price', 'is_active', 'is_semi_finished', 'popularity_weight'])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
            'is_semi_finished' => 'boolean',
            'popularity_weight' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function recipes(): HasMany
    {
        return $this->hasMany(ProductRecipe::class);
    }

    public function transactionItems(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function productionRecords(): HasMany
    {
        return $this->hasMany(ProductionRecord::class);
    }

    /**
     * FR-08: produk aktif adalah referensi untuk generator transaksi dummy.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * PENYESUAIAN-TA.md Bagian 3: produk yang benar-benar dijual ke pelanggan -
     * aktif DAN bukan bahan setengah jadi (sirup/cold brew/gelato base batch
     * pagi). Generator transaksi dummy (TransactionSimulatorService) wajib
     * pakai scope ini, bukan scopeActive() langsung, supaya item internal
     * produksi tidak pernah terjual di simulasi.
     */
    public function scopeSellable(Builder $query): Builder
    {
        return $query->active()->where('is_semi_finished', false);
    }
}