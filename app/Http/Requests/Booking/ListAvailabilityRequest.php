<?php

namespace App\Http\Requests\Booking;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListAvailabilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date' => ['required', 'date'],
            'services' => ['required', 'array', 'min:1'],
            'services.*' => ['integer', 'distinct', Rule::exists('services', 'id')],
            'barber_id' => ['nullable', 'integer', Rule::exists('barber_profiles', 'id')],
        ];
    }
}
