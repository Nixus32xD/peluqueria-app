<?php

namespace App\Http\Requests\Appointments;

use App\Enums\AppointmentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAppointmentOutcomeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                Rule::in([
                    AppointmentStatus::Completed->value,
                    AppointmentStatus::Rejected->value,
                    AppointmentStatus::NoShow->value,
                ]),
            ],
            'reason' => ['nullable', 'string', 'max:255'],
        ];
    }
}
