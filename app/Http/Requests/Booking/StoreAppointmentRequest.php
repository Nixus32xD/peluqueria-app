<?php

namespace App\Http\Requests\Booking;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'services' => ['required', 'array', 'min:1'],
            'services.*' => ['integer', 'distinct', Rule::exists('services', 'id')],
            'starts_at' => ['required', 'date'],
            'requested_barber_id' => ['nullable', 'integer', Rule::exists('barber_profiles', 'id')],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
