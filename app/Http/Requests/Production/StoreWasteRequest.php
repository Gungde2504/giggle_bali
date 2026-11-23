<?php

namespace App\Http\Requests\Production;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * FR-23: waste bahan baku ATAU produk jadi - salah satu, tidak dua-duanya.
 * Waste bahan memicu StockService::reduce(); waste produk tidak
 * (sistem ini tidak melacak stok produk jadi).
 */
class StoreWasteRequest extends FormRequest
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
            'production_record_id' => ['nullable', 'exists:production_records,id'],
            'ingredient_id' => ['nullable', 'exists:ingredients,id'],
            'product_id' => ['nullable', 'exists:products,id'],
            'quantity' => ['required', 'numeric', 'min:0.001'],
            'reason' => ['required', 'string', 'max:255'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $hasIngredient = $this->filled('ingredient_id');
            $hasProduct = $this->filled('product_id');

            if ($hasIngredient === $hasProduct) {
                $validator->errors()->add('ingredient_id', 'Pilih salah satu: bahan baku atau produk jadi (tidak boleh dua-duanya atau kosong).');
            }
        });
    }
}