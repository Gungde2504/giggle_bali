<?php

namespace App\Http\Requests\Menu;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Otorisasi sudah ditangani middleware role:owner di routes/owner.php.
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(fn ($query) => $query->where('type', 'product')),
            ],
            'price' => ['required', 'numeric', 'min:0'],
            'is_semi_finished' => ['sometimes', 'boolean'],
        ];
    }
}
