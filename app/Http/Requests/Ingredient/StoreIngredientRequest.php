<?php

namespace App\Http\Requests\Ingredient;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * FR-25, FR-26, ALUR §8: data bahan baku meliputi nama, kategori,
 * satuan dasar, stok awal, batas minimum, dan kedaluwarsa (opsional).
 * Stok di sini adalah stok AWAL (baseline) saat bahan pertama kali
 * didaftarkan - bukan titik pengurangan/penambahan stok operasional
 * (itu lewat StockService di modul Pembelian/Stok, keputusan Tahap 2 §2).
 */
class StoreIngredientRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255', 'unique:ingredients,name'],
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where(fn ($query) => $query->where('type', 'ingredient')),
            ],
            'unit_id' => ['required', 'exists:units,id'],
            'current_stock' => ['required', 'numeric', 'min:0'],
            'minimum_stock' => ['required', 'numeric', 'min:0'],
            'expiry_date' => ['nullable', 'date'],
        ];
    }
}