<?php

namespace App\Http\Requests\Ingredient;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Catatan: tidak ada field current_stock di sini dengan sengaja.
 * Setelah bahan dibuat, stok hanya berubah lewat StockService
 * (pembelian, pemakaian, stock opname) - satu titik perubahan stok,
 * konsisten dengan keputusan Tahap 2 §2. Form ubah bahan hanya
 * mengubah data master (nama, kategori, satuan, batas minimum,
 * kedaluwarsa), bukan saldo stok.
 */
class UpdateIngredientRequest extends FormRequest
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
        $ingredient = $this->route('ingredient');

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('ingredients', 'name')->ignore($ingredient)],
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where(fn ($query) => $query->where('type', 'ingredient')),
            ],
            'unit_id' => ['required', 'exists:units,id'],
            'minimum_stock' => ['required', 'numeric', 'min:0'],
            'expiry_date' => ['nullable', 'date'],
        ];
    }
}