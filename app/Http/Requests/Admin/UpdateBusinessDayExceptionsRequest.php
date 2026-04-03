<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateBusinessDayExceptionsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'exceptions' => ['required', 'array'],
            'exceptions.*.exception_date' => ['required', 'date'],
            'exceptions.*.is_closed' => ['required', 'boolean'],
            'exceptions.*.opens_at' => ['nullable', 'date_format:H:i'],
            'exceptions.*.closes_at' => ['nullable', 'date_format:H:i'],
            'exceptions.*.reason' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $exceptions = $this->validated('exceptions', []);
            $seenDates = [];

            foreach ($exceptions as $index => $exception) {
                $date = $exception['exception_date'];
                $isClosed = (bool) $exception['is_closed'];
                $opensAt = $exception['opens_at'] ?? null;
                $closesAt = $exception['closes_at'] ?? null;

                if (in_array($date, $seenDates, true)) {
                    $validator->errors()->add(
                        "exceptions.$index.exception_date",
                        'No puedes repetir la misma fecha mas de una vez.',
                    );
                }

                $seenDates[] = $date;

                if ($isClosed) {
                    continue;
                }

                if (blank($opensAt) || blank($closesAt)) {
                    $validator->errors()->add(
                        "exceptions.$index.opens_at",
                        'Debes indicar apertura y cierre cuando la fecha no esta cerrada.',
                    );

                    continue;
                }

                if ($closesAt <= $opensAt) {
                    $validator->errors()->add(
                        "exceptions.$index.closes_at",
                        'La hora de cierre debe ser posterior a la apertura.',
                    );
                }
            }
        });
    }
}
