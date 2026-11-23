<?php

namespace App\Http\Requests\Production;

use Illuminate\Foundation\Http\FormRequest;

/**
 * FR-21: catat hasil produksi. Tidak otomatis memotong stok bahan -
 * pemakaian bahan dicatat terpisah lewat FR-22 (IngredientUsage).
 */
class StoreProductionRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'production_plan_id' => ['nullable', 'exists:production_plans,id'],
            'product_id' => ['required', 'exists:products,id'],
            'quantity_produced' => ['required', 'numeric', 'min:0.01'],
            'notes' => ['nullable', 'string'],
        ];
    }
}