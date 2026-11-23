<?php

namespace App\Http\Requests\Production;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductionPlanRequest extends FormRequest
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
            'product_id' => ['required', 'exists:products,id'],
            'planned_quantity' => ['required', 'numeric', 'min:0.01'],
            'planned_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }
}