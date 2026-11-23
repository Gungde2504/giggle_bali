<?php

namespace App\Http\Requests\Inventory;

use App\Models\Ingredient;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * FR-29, aturan bisnis §8.10: alasan wajib diisi kalau ada selisih.
 */
class StoreStockOpnameRequest extends FormRequest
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
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.ingredient_id' => ['required', 'distinct', 'exists:ingredients,id'],
            'items.*.physical_quantity' => ['required', 'numeric', 'min:0'],
            'items.*.reason' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            foreach ($this->input('items', []) as $index => $item) {
                $ingredient = Ingredient::find($item['ingredient_id'] ?? null);

                if ($ingredient === null) {
                    continue;
                }

                $physical = (float) ($item['physical_quantity'] ?? 0);
                $hasDifference = round($physical - (float) $ingredient->current_stock, 3) !== 0.0;

                if ($hasDifference && empty($item['reason'])) {
                    $validator->errors()->add("items.$index.reason", 'Alasan wajib diisi jika ada selisih stok (aturan bisnis §8.10).');
                }
            }
        });
    }
}