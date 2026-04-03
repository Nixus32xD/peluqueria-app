<?php

namespace App\Actions\Appointments;

use App\Enums\AppointmentStatus;
use App\Exceptions\AvailabilityException;
use App\Models\Appointment;
use App\Models\User;
use App\Notifications\AppointmentCancelledNotification;
use App\Services\Appointments\AppointmentStatusLogger;
use Illuminate\Support\Facades\DB;

class CancelAppointmentAction
{
    public function __construct(
        protected AppointmentStatusLogger $statusLogger,
    ) {
    }

    public function execute(
        Appointment $appointment,
        User $actor,
        ?string $reason = null,
    ): Appointment {
        return DB::transaction(function () use ($appointment, $actor, $reason): Appointment {
            $appointment = Appointment::query()
                ->with(['customer', 'barber.user', 'requestedBarber.user', 'services.service'])
                ->whereKey($appointment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($appointment->status->isTerminal()) {
                throw new AvailabilityException('appointment', 'El turno ya no admite cancelacion.');
            }

            $previousStatus = $appointment->status;

            $appointment->forceFill([
                'status' => AppointmentStatus::Cancelled,
                'cancelled_at' => now(),
                'cancellation_reason' => $reason,
            ])->save();

            $this->statusLogger->log(
                $appointment,
                $previousStatus,
                AppointmentStatus::Cancelled,
                $actor,
                $reason,
            );

            DB::afterCommit(function () use ($appointment): void {
                $notification = new AppointmentCancelledNotification($appointment);
                $appointment->customer?->notify($notification);
                $appointment->barber?->user?->notify($notification);

                if ($appointment->barber === null && $appointment->requestedBarber?->user !== null) {
                    $appointment->requestedBarber->user->notify($notification);
                }
            });

            return $appointment;
        });
    }
}
