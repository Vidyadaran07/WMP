<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DateRangeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'range' => ['nullable', Rule::in(['today', '7d', '30d', '90d'])],
        ];
    }

    public function validatedRange(): array
    {
        $data = $this->validated();
        if (!empty($data['range'])) {
            $now = now();
            return match ($data['range']) {
                'today' => ['start' => $now->copy()->startOfDay(), 'end' => $now->copy()->endOfDay()],
                '7d' => ['start' => $now->copy()->subDays(6)->startOfDay(), 'end' => $now->copy()->endOfDay()],
                '30d' => ['start' => $now->copy()->subDays(29)->startOfDay(), 'end' => $now->copy()->endOfDay()],
                '90d' => ['start' => $now->copy()->subDays(89)->startOfDay(), 'end' => $now->copy()->endOfDay()],
                default => ['start' => null, 'end' => null],
            };
        }

        $start = isset($data['start_date']) ? now()->parse($data['start_date'])->startOfDay() : null;
        $end = isset($data['end_date']) ? now()->parse($data['end_date'])->endOfDay() : null;
        return ['start' => $start, 'end' => $end];
    }
}


