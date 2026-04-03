<?php

namespace App\Http\Requests\Barber;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBarberAvailabilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canManageBarberArea() ?? false;
    }

    public function rules(): array
    {
        return [
            'hours' => ['required', 'array'],
            'hours.*.day_of_week' => ['required', 'integer', 'between:0,6'],
            'hours.*.intervals' => ['nullable', 'array'],
            'hours.*.intervals.*.starts_at' => ['required_with:hours.*.intervals', 'date_format:H:i'],
            'hours.*.intervals.*.ends_at' => ['required_with:hours.*.intervals', 'date_format:H:i', 'after:hours.*.intervals.*.starts_at'],
            'blocks' => ['nullable', 'array'],
            'blocks.*.starts_at' => ['required_with:blocks', 'date'],
            'blocks.*.ends_at' => ['required_with:blocks', 'date', 'after:blocks.*.starts_at'],
            'blocks.*.reason' => ['nullable', 'string', 'max:255'],
        ];
    }
}
