<?php

namespace App\Actions\Appointments;

use App\Enums\AppointmentStatus;
use App\Exceptions\AvailabilityException;
use App\Models\Appointment;
use App\Models\User;
use App\Services\Appointments\AppointmentStatusLogger;
use Illuminate\Support\Facades\DB;

class CompleteAppointmentAction
{
    public function __construct(
        protected AppointmentStatusLogger $statusLogger,
    ) {
    }

    public function execute(
        Appointment $appointment,
        AppointmentStatus $targetStatus,
        User $actor,
        ?string $reason = null,
    ): Appointment {
        if (! in_array($targetStatus, [
            AppointmentStatus::Completed,
            AppointmentStatus::Rejected,
            AppointmentStatus::NoShow,
        ], true)) {
            throw new AvailabilityException('status', 'Estado final invalido.');
        }

        return DB::transaction(function () use ($appointment, $targetStatus, $actor, $reason): Appointment {
            $appointment = Appointment::query()
                ->whereKey($appointment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($appointment->status->isTerminal()) {
                throw new AvailabilityException('appointment', 'El turno ya esta cerrado.');
            }

            $previousStatus = $appointment->status;

            $appointment->forceFill([
                'status' => $targetStatus,
                'completed_at' => in_array($targetStatus, [AppointmentStatus::Completed, AppointmentStatus::NoShow], true)
                    ? now()
                    : $appointment->completed_at,
            ])->save();

            $this->statusLogger->log(
                $appointment,
                $previousStatus,
                $targetStatus,
                $actor,
                $reason,
            );

            return $appointment;
        });
    }
}
