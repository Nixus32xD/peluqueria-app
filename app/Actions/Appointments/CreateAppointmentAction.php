<?php

namespace App\Actions\Appointments;

use App\Enums\AppointmentStatus;
use App\Exceptions\AvailabilityException;
use App\Models\Appointment;
use App\Models\AppointmentService;
use App\Models\BarberProfile;
use App\Models\BusinessSetting;
use App\Models\Service;
use App\Models\User;
use App\Notifications\AppointmentConfirmedNotification;
use App\Notifications\AppointmentRequestedNotification;
use App\Services\Appointments\AppointmentStatusLogger;
use App\Services\Availability\AvailabilityService;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CreateAppointmentAction
{
    public function __construct(
        protected AvailabilityService $availabilityService,
        protected AppointmentStatusLogger $statusLogger,
    ) {
    }

    /**
     * @param Collection<int, Service> $services
     */
    public function execute(
        User $customer,
        Collection $services,
        CarbonInterface $startsAt,
        ?BarberProfile $requestedBarber = null,
        ?string $notes = null,
    ): Appointment {
        return DB::transaction(function () use ($customer, $services, $startsAt, $requestedBarber, $notes): Appointment {
            $settings = BusinessSetting::current();
            $totals = $this->availabilityService->calculateTotals($services);
            $endsAt = $startsAt->copy()->addMinutes($totals['duration_minutes']);

            User::query()->whereKey($customer->id)->lockForUpdate()->firstOrFail();

            if ($requestedBarber !== null) {
                $requestedBarber = BarberProfile::query()
                    ->with('user')
                    ->whereKey($requestedBarber->id)
                    ->lockForUpdate()
                    ->firstOrFail();
            } else {
                $candidateIds = $this->availabilityService
                    ->eligibleBarbersForPending($services, $startsAt, $endsAt)
                    ->pluck('id')
                    ->all();

                if ($candidateIds === []) {
                    throw new AvailabilityException('starts_at', 'No hay peluqueros disponibles para ese bloque.');
                }

                BarberProfile::query()
                    ->whereKey($candidateIds)
                    ->lockForUpdate()
                    ->get();

                Appointment::query()
                    ->where('status', AppointmentStatus::Pending->value)
                    ->whereNull('barber_id')
                    ->where('starts_at', '<', $endsAt)
                    ->where('ends_at', '>', $startsAt)
                    ->lockForUpdate()
                    ->get();
            }

            $availability = $this->availabilityService->ensureCanBook(
                $customer,
                $services,
                $startsAt,
                $requestedBarber,
            );

            $status = AppointmentStatus::Pending;
            $barberId = null;
            $confirmedAt = null;

            if ($requestedBarber !== null && $settings->auto_confirm_specific_barber) {
                $status = AppointmentStatus::Confirmed;
                $barberId = $requestedBarber->id;
                $confirmedAt = now();
            } elseif ($requestedBarber !== null) {
                $barberId = $requestedBarber->id;
            }

            $appointment = Appointment::query()->create([
                'customer_id' => $customer->id,
                'requested_barber_id' => $requestedBarber?->id,
                'barber_id' => $barberId,
                'status' => $status,
                'starts_at' => $availability['starts_at'],
                'ends_at' => $availability['ends_at'],
                'total_duration_minutes' => $totals['duration_minutes'],
                'total_price' => $totals['total_price'],
                'customer_name_snapshot' => $customer->name,
                'customer_email_snapshot' => $customer->email,
                'customer_phone_snapshot' => $customer->phone,
                'notes' => $notes,
                'confirmed_at' => $confirmedAt,
            ]);

            $services->each(function (Service $service) use ($appointment): void {
                AppointmentService::query()->create([
                    'appointment_id' => $appointment->id,
                    'service_id' => $service->id,
                    'service_name_snapshot' => $service->name,
                    'duration_minutes' => $service->duration_minutes,
                    'buffer_minutes' => $service->buffer_minutes,
                    'price' => $service->price,
                ]);
            });

            $this->statusLogger->log(
                $appointment,
                null,
                $status,
                $customer,
                null,
                ['requested_barber_id' => $requestedBarber?->id],
            );

            DB::afterCommit(function () use ($appointment, $status, $requestedBarber): void {
                $appointment->loadMissing(['customer', 'barber.user', 'requestedBarber.user', 'services']);

                if ($status === AppointmentStatus::Confirmed) {
                    $appointment->customer?->notify(new AppointmentConfirmedNotification($appointment));
                    $appointment->barber?->user?->notify(new AppointmentConfirmedNotification($appointment, true));

                    return;
                }

                $appointment->customer?->notify(new AppointmentRequestedNotification($appointment));

                User::query()
                    ->where('is_admin', true)
                    ->get()
                    ->each(fn (User $admin) => $admin->notify(new AppointmentRequestedNotification($appointment, true)));

                if ($requestedBarber !== null && $appointment->requestedBarber?->user !== null) {
                    $appointment->requestedBarber->user->notify(new AppointmentRequestedNotification($appointment, true));
                }
            });

            return $appointment->fresh(['customer', 'barber.user', 'requestedBarber.user', 'services.service']);
        });
    }
}
