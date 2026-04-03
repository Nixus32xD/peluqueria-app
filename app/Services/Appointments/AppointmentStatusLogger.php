<?php

namespace App\Services\Appointments;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\AppointmentStatusHistory;
use App\Models\User;

class AppointmentStatusLogger
{
    public function log(
        Appointment $appointment,
        AppointmentStatus|string|null $fromStatus,
        AppointmentStatus|string $toStatus,
        ?User $changedBy = null,
        ?string $reason = null,
        array $metadata = [],
    ): AppointmentStatusHistory {
        return AppointmentStatusHistory::query()->create([
            'appointment_id' => $appointment->id,
            'from_status' => $fromStatus instanceof AppointmentStatus ? $fromStatus->value : $fromStatus,
            'to_status' => $toStatus instanceof AppointmentStatus ? $toStatus->value : $toStatus,
            'changed_by' => $changedBy?->id,
            'reason' => $reason,
            'metadata' => $metadata ?: null,
            'created_at' => now(),
        ]);
    }
}
