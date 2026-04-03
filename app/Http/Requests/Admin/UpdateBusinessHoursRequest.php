<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBusinessHoursRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'hours' => ['required', 'array'],
            'hours.*.day_of_week' => ['required', 'integer', 'between:0,6'],
            'hours.*.intervals' => ['nullable', 'array'],
            'hours.*.intervals.*.opens_at' => ['required_with:hours.*.intervals', 'date_format:H:i'],
            'hours.*.intervals.*.closes_at' => ['required_with:hours.*.intervals', 'date_format:H:i', 'after:hours.*.intervals.*.opens_at'],
        ];
    }
}
