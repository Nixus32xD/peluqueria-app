<?php

namespace App\Actions\Appointments;

use App\Enums\AppointmentStatus;
use App\Exceptions\AvailabilityException;
use App\Models\Appointment;
use App\Models\BarberProfile;
use App\Models\User;
use App\Notifications\AppointmentConfirmedNotification;
use App\Services\Appointments\AppointmentStatusLogger;
use App\Services\Availability\AvailabilityService;
use Illuminate\Support\Facades\DB;

class AssignPendingAppointmentAction
{
    public function __construct(
        protected AvailabilityService $availabilityService,
        protected AppointmentStatusLogger $statusLogger,
    ) {
    }

    public function execute(
        Appointment $appointment,
        BarberProfile $barber,
        User $actor,
    ): Appointment {
        return DB::transaction(function () use ($appointment, $barber, $actor): Appointment {
            $appointment = Appointment::query()
                ->with(['services.service', 'customer', 'requestedBarber'])
                ->whereKey($appointment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $appointment->isPending()) {
                throw new AvailabilityException('appointment', 'El turno ya no esta pendiente.');
            }

            $barber = BarberProfile::query()
                ->with('user')
                ->whereKey($barber->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->availabilityService->ensurePendingCanBeAssigned($appointment, $barber);

            $previousStatus = $appointment->status;

            $appointment->forceFill([
                'barber_id' => $barber->id,
                'status' => AppointmentStatus::Confirmed,
                'assigned_by' => $actor->id,
                'assigned_at' => now(),
                'confirmed_at' => now(),
            ])->save();

            $this->statusLogger->log(
                $appointment,
                $previousStatus,
                AppointmentStatus::Confirmed,
                $actor,
                'Turno pendiente tomado manualmente.',
            );

            DB::afterCommit(function () use ($appointment): void {
                $appointment->loadMissing(['customer', 'barber.user', 'services']);
                $appointment->customer?->notify(new AppointmentConfirmedNotification($appointment));
                $appointment->barber?->user?->notify(new AppointmentConfirmedNotification($appointment, true));
            });

            return $appointment->fresh(['customer', 'barber.user', 'requestedBarber.user', 'services.service']);
        });
    }
}
