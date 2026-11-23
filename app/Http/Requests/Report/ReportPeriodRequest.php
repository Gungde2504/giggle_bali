<?php

namespace App\Http\Requests\Report;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

/**
 * FR-43: filter periode untuk laporan. Default ke bulan berjalan
 * kalau from/to tidak diisi.
 */
class ReportPeriodRequest extends FormRequest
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
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ];
    }

    public function periodStart(): Carbon
    {
        return $this->filled('from')
            ? Carbon::parse($this->input('from'))->startOfDay()
            : now()->startOfMonth();
    }

    public function periodEnd(): Carbon
    {
        return $this->filled('to')
            ? Carbon::parse($this->input('to'))->endOfDay()
            : now()->endOfMonth();
    }
}