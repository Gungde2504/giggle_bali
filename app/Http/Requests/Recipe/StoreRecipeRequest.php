<?php

namespace App\Http\Requests\Recipe;

use App\Models\Ingredient;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * FR-17, FR-18: satu baris item = satu bahan + kuantitas standar.
 * Satuan wajib sama dengan satuan dasar bahan (keputusan Tahap 2,
 * PRD §8.12) - tidak ada konversi otomatis.
 */
class StoreRecipeRequest extends FormRequest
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
            'items' => ['required', 'array', 'min:1'],
            'items.*.ingredient_id' => ['required', 'distinct', 'exists:ingredients,id'],
            'items.*.unit_id' => ['required', 'exists:units,id'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.001'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            foreach ($this->input('items', []) as $index => $item) {
                $ingredient = Ingredient::find($item['ingredient_id'] ?? null);

                if ($ingredient !== null && (int) ($item['unit_id'] ?? 0) !== $ingredient->unit_id) {
                    $validator->errors()->add(
                        "items.$index.unit_id",
                        'Satuan resep harus sama dengan satuan dasar bahan ini (tidak ada konversi otomatis).'
                    );
                }
            }
        });
    }
}