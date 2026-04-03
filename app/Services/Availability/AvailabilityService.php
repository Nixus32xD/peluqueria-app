<?php

namespace App\Services\Availability;

use App\Enums\AppointmentStatus;
use App\Exceptions\AvailabilityException;
use App\Models\Appointment;
use App\Models\BarberProfile;
use App\Models\BusinessSetting;
use App\Models\Service;
use App\Models\User;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class AvailabilityService
{
    public function settings(): BusinessSetting
    {
        return BusinessSetting::current();
    }

    /**
     * @param Collection<int, Service> $services
     * @return array{duration_minutes:int,total_price:float}
     */
    public function calculateTotals(Collection $services): array
    {
        return [
            'duration_minutes' => (int) $services->sum(
                fn (Service $service): int => $service->duration_minutes + $service->buffer_minutes,
            ),
            'total_price' => (float) $services->sum('price'),
        ];
    }

    public function parseStart(string $value): CarbonImmutable
    {
        return CarbonImmutable::parse($value, config('app.timezone'));
    }

    /**
     * @param Collection<int, Service> $services
     * @return array{starts_at:CarbonImmutable,ends_at:CarbonImmutable,barbers:Collection<int, BarberProfile>}
     */
    public function ensureCanBook(
        User $customer,
        Collection $services,
        CarbonInterface $startsAt,
        ?BarberProfile $requestedBarber = null,
        ?Appointment $ignoreAppointment = null,
    ): array {
        if (! $customer->is_active) {
            throw new AvailabilityException('booking', 'La cuenta del cliente no esta activa.');
        }

        if ($services->isEmpty()) {
            throw new AvailabilityException('services', 'Debes seleccionar al menos un servicio.');
        }

        $settings = $this->settings();
        $startsAt = CarbonImmutable::instance($startsAt)->setTimezone(config('app.timezone'));
        $this->ensureWithinBookingWindow($startsAt, $settings);

        $totals = $this->calculateTotals($services);
        $endsAt = $startsAt->addMinutes($totals['duration_minutes']);

        if (! $this->fitsAnyInterval($this->businessIntervalsForDate($startsAt), $startsAt, $endsAt)) {
            throw new AvailabilityException('starts_at', 'El local no atiende en el horario seleccionado.');
        }

        if ($this->customerHasConflict($customer, $startsAt, $endsAt, $ignoreAppointment?->id)) {
            throw new AvailabilityException('starts_at', 'Ya tienes otro turno en ese horario.');
        }

        if ($requestedBarber !== null) {
            $this->ensureSpecificBarberCanTake($requestedBarber, $services, $startsAt, $endsAt, $ignoreAppointment?->id);

            return [
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'barbers' => collect([$requestedBarber]),
            ];
        }

        $eligibleBarbers = $this->eligibleBarbersForPending($services, $startsAt, $endsAt, $ignoreAppointment?->id);

        if ($eligibleBarbers->isEmpty()) {
            throw new AvailabilityException('starts_at', 'No hay capacidad disponible para ese horario.');
        }

        if (! $this->hasPendingCapacity($services, $startsAt, $endsAt, $ignoreAppointment?->id)) {
            throw new AvailabilityException('starts_at', 'Ese bloque ya no tiene capacidad disponible.');
        }

        return [
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'barbers' => $eligibleBarbers,
        ];
    }

    /**
     * @param Collection<int, Service> $services
     */
    public function ensureSpecificBarberCanTake(
        BarberProfile $barber,
        Collection $services,
        CarbonInterface $startsAt,
        CarbonInterface $endsAt,
        ?int $ignoreAppointmentId = null,
    ): void {
        if (! $barber->active || ! $barber->user?->is_active) {
            throw new AvailabilityException('requested_barber_id', 'El peluquero seleccionado no esta disponible.');
        }

        $serviceIds = $services->pluck('id')->filter()->unique()->values();
        $supportedServices = $barber->services()
            ->whereIn('services.id', $serviceIds)
            ->count();

        if ($supportedServices !== $serviceIds->count()) {
            throw new AvailabilityException('services', 'El peluquero seleccionado no realiza todos los servicios elegidos.');
        }

        if (! $this->fitsAnyInterval($this->barberIntervalsForDate($barber, $startsAt), $startsAt, $endsAt)) {
            throw new AvailabilityException('starts_at', 'El peluquero no atiende en ese horario.');
        }

        if ($this->barberHasBlock($barber, $startsAt, $endsAt)) {
            throw new AvailabilityException('starts_at', 'El peluquero tiene ese horario bloqueado.');
        }

        if ($this->barberHasConflict($barber, $startsAt, $endsAt, $ignoreAppointmentId)) {
            throw new AvailabilityException('starts_at', 'El peluquero ya tiene un turno en ese horario.');
        }
    }

    public function ensurePendingCanBeAssigned(Appointment $appointment, BarberProfile $barber): void
    {
        $services = $appointment->services
            ->pluck('service')
            ->filter()
            ->values();

        if ($services->isEmpty()) {
            $services = Service::query()
                ->whereIn('id', $appointment->services->pluck('service_id')->filter()->all())
                ->get();
        }

        $this->ensureSpecificBarberCanTake(
            $barber,
            $services,
            $appointment->starts_at,
            $appointment->ends_at,
            $appointment->id,
        );

        if ($appointment->requested_barber_id !== null && $appointment->requested_barber_id !== $barber->id) {
            throw new AvailabilityException('barber_id', 'Ese turno estaba reservado para otro peluquero.');
        }
    }

    /**
     * @param Collection<int, Service> $services
     * @return Collection<int, BarberProfile>
     */
    public function eligibleBarbersForPending(
        Collection $services,
        CarbonInterface $startsAt,
        CarbonInterface $endsAt,
        ?int $ignoreAppointmentId = null,
    ): Collection {
        return $this->baseEligibleBarbers(
            $services,
            $startsAt,
            $endsAt,
            true,
            $ignoreAppointmentId,
        );
    }

    /**
     * @param Collection<int, Service> $services
     * @return Collection<int, BarberProfile>
     */
    public function baseEligibleBarbers(
        Collection $services,
        CarbonInterface $startsAt,
        CarbonInterface $endsAt,
        bool $requirePendingOptIn = false,
        ?int $ignoreAppointmentId = null,
    ): Collection {
        $serviceIds = $services->pluck('id')->filter()->unique()->values();

        if ($serviceIds->isEmpty()) {
            return collect();
        }

        return BarberProfile::query()
            ->with(['user', 'services'])
            ->where('active', true)
            ->whereHas('user', fn (Builder $query) => $query->where('is_active', true))
            ->when(
                $requirePendingOptIn,
                fn (Builder $query) => $query->where('accepts_pending_appointments', true),
            )
            ->whereHas(
                'services',
                fn (Builder $query) => $query->whereIn('services.id', $serviceIds),
                '=',
                $serviceIds->count(),
            )
            ->orderBy('sort_order')
            ->get()
            ->filter(function (BarberProfile $barber) use ($startsAt, $endsAt, $ignoreAppointmentId): bool {
                return $this->fitsAnyInterval($this->barberIntervalsForDate($barber, $startsAt), $startsAt, $endsAt)
                    && ! $this->barberHasBlock($barber, $startsAt, $endsAt)
                    && ! $this->barberHasConflict($barber, $startsAt, $endsAt, $ignoreAppointmentId);
            })
            ->values();
    }

    /**
     * @param Collection<int, Service> $services
     */
    public function hasPendingCapacity(
        Collection $services,
        CarbonInterface $startsAt,
        CarbonInterface $endsAt,
        ?int $ignoreAppointmentId = null,
    ): bool {
        $candidateBarberIds = $this->eligibleBarbersForPending($services, $startsAt, $endsAt, $ignoreAppointmentId)
            ->pluck('id')
            ->all();

        if ($candidateBarberIds === []) {
            return false;
        }

        $pendingAppointments = Appointment::query()
            ->with(['services.service'])
            ->where('status', AppointmentStatus::Pending->value)
            ->whereNull('barber_id')
            ->when($ignoreAppointmentId !== null, fn (Builder $query) => $query->whereKeyNot($ignoreAppointmentId))
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt)
            ->get();

        $candidateSets = $pendingAppointments
            ->map(function (Appointment $appointment): array {
                return $this->candidateBarberIdsForPendingAppointment($appointment);
            })
            ->all();

        $candidateSets[] = $candidateBarberIds;

        return $this->canAllocateCandidateSets($candidateSets);
    }

    /**
     * @param Collection<int, Service> $services
     * @return list<array{starts_at:string,label:string,available_barbers:int}>
     */
    public function listAvailableSlots(
        CarbonInterface $date,
        Collection $services,
        ?BarberProfile $barber = null,
    ): array {
        $settings = $this->settings();
        $totals = $this->calculateTotals($services);
        $slotInterval = max(5, $settings->slot_interval_minutes);
        $slots = [];

        foreach ($this->businessIntervalsForDate($date) as $interval) {
            $cursor = $interval['start'];
            $lastPossibleStart = $interval['end']->subMinutes($totals['duration_minutes']);

            while ($cursor <= $lastPossibleStart) {
                if ($cursor->greaterThanOrEqualTo(now()->addMinutes($settings->min_notice_minutes))
                    && $cursor->lessThanOrEqualTo(now()->addDays($settings->booking_horizon_days))) {
                    $end = $cursor->addMinutes($totals['duration_minutes']);

                    if ($barber !== null) {
                        try {
                            $this->ensureSpecificBarberCanTake($barber, $services, $cursor, $end);

                            $slots[] = [
                                'starts_at' => $cursor->toDateTimeString(),
                                'label' => $cursor->format('H:i'),
                                'available_barbers' => 1,
                            ];
                        } catch (AvailabilityException) {
                            // slot not available for this barber
                        }
                    } else {
                        $eligibleBarbers = $this->eligibleBarbersForPending($services, $cursor, $end);

                        if ($eligibleBarbers->isNotEmpty() && $this->hasPendingCapacity($services, $cursor, $end)) {
                            $slots[] = [
                                'starts_at' => $cursor->toDateTimeString(),
                                'label' => $cursor->format('H:i'),
                                'available_barbers' => $eligibleBarbers->count(),
                            ];
                        }
                    }
                }

                $cursor = $cursor->addMinutes($slotInterval);
            }
        }

        return $slots;
    }

    /**
     * @return Collection<int, array{start:CarbonImmutable,end:CarbonImmutable}>
     */
    public function businessIntervalsForDate(CarbonInterface $date): Collection
    {
        $settings = $this->settings();
        $date = CarbonImmutable::instance($date)->setTimezone(config('app.timezone'));

        $exceptions = $settings->dayExceptions()
            ->whereDate('exception_date', $date->toDateString())
            ->orderBy('opens_at')
            ->get();

        if ($exceptions->contains('is_closed', true)) {
            return collect();
        }

        if ($exceptions->isNotEmpty()) {
            return $exceptions
                ->filter(fn ($exception) => $exception->opens_at && $exception->closes_at)
                ->map(fn ($exception) => $this->intervalFromTimes($date, $exception->opens_at, $exception->closes_at))
                ->values();
        }

        return $settings->businessHours()
            ->where('day_of_week', $date->dayOfWeek)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($hour) => $this->intervalFromTimes($date, $hour->opens_at, $hour->closes_at))
            ->values();
    }

    /**
     * @return Collection<int, array{start:CarbonImmutable,end:CarbonImmutable}>
     */
    public function barberIntervalsForDate(BarberProfile $barber, CarbonInterface $date): Collection
    {
        $date = CarbonImmutable::instance($date)->setTimezone(config('app.timezone'));

        return $barber->availabilities()
            ->where('day_of_week', $date->dayOfWeek)
            ->where('is_active', true)
            ->orderBy('starts_at')
            ->get()
            ->map(fn ($availability) => $this->intervalFromTimes($date, $availability->starts_at, $availability->ends_at))
            ->values();
    }

    protected function ensureWithinBookingWindow(CarbonInterface $startsAt, BusinessSetting $settings): void
    {
        if ($startsAt->lessThan(now()->addMinutes($settings->min_notice_minutes))) {
            throw new AvailabilityException('starts_at', 'Debes reservar con mayor anticipacion.');
        }

        if ($startsAt->greaterThan(now()->addDays($settings->booking_horizon_days)->endOfDay())) {
            throw new AvailabilityException('starts_at', 'La fecha elegida queda fuera del horizonte de reservas.');
        }
    }

    protected function customerHasConflict(
        User $customer,
        CarbonInterface $startsAt,
        CarbonInterface $endsAt,
        ?int $ignoreAppointmentId = null,
    ): bool {
        return Appointment::query()
            ->where('customer_id', $customer->id)
            ->whereIn('status', AppointmentStatus::reservableStatuses())
            ->when($ignoreAppointmentId !== null, fn (Builder $query) => $query->whereKeyNot($ignoreAppointmentId))
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt)
            ->exists();
    }

    protected function barberHasConflict(
        BarberProfile $barber,
        CarbonInterface $startsAt,
        CarbonInterface $endsAt,
        ?int $ignoreAppointmentId = null,
    ): bool {
        return Appointment::query()
            ->where('barber_id', $barber->id)
            ->whereIn('status', AppointmentStatus::reservableStatuses())
            ->when($ignoreAppointmentId !== null, fn (Builder $query) => $query->whereKeyNot($ignoreAppointmentId))
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt)
            ->exists();
    }

    protected function barberHasBlock(
        BarberProfile $barber,
        CarbonInterface $startsAt,
        CarbonInterface $endsAt,
    ): bool {
        return $barber->blocks()
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt)
            ->exists();
    }

    /**
     * @return array{start:CarbonImmutable,end:CarbonImmutable}
     */
    protected function intervalFromTimes(CarbonImmutable $date, string $start, string $end): array
    {
        return [
            'start' => $date->setTimeFromTimeString($start),
            'end' => $date->setTimeFromTimeString($end),
        ];
    }

    /**
     * @param Collection<int, array{start:CarbonImmutable,end:CarbonImmutable}> $intervals
     */
    protected function fitsAnyInterval(Collection $intervals, CarbonInterface $startsAt, CarbonInterface $endsAt): bool
    {
        return $intervals->contains(
            fn (array $interval): bool => $startsAt->greaterThanOrEqualTo($interval['start'])
                && $endsAt->lessThanOrEqualTo($interval['end']),
        );
    }

    /**
     * @return list<int>
     */
    protected function candidateBarberIdsForPendingAppointment(Appointment $appointment): array
    {
        $services = $appointment->services->pluck('service')->filter()->values();

        if ($services->isEmpty()) {
            $services = Service::query()
                ->whereIn('id', $appointment->services->pluck('service_id')->filter()->all())
                ->get();
        }

        if ($appointment->requested_barber_id !== null) {
            try {
                $barber = BarberProfile::query()->with('user', 'services')->findOrFail($appointment->requested_barber_id);
                $this->ensureSpecificBarberCanTake($barber, $services, $appointment->starts_at, $appointment->ends_at, $appointment->id);

                return [$barber->id];
            } catch (\Throwable) {
                return [];
            }
        }

        return $this->eligibleBarbersForPending(
            $services,
            $appointment->starts_at,
            $appointment->ends_at,
            $appointment->id,
        )->pluck('id')->all();
    }

    /**
     * @param list<list<int>> $candidateSets
     */
    protected function canAllocateCandidateSets(array $candidateSets): bool
    {
        usort($candidateSets, fn (array $left, array $right): int => count($left) <=> count($right));

        if (collect($candidateSets)->contains(fn (array $candidateSet): bool => $candidateSet === [])) {
            return false;
        }

        return $this->backtrackAllocation($candidateSets, 0, []);
    }

    /**
     * @param list<list<int>> $candidateSets
     * @param list<int> $usedBarbers
     */
    protected function backtrackAllocation(array $candidateSets, int $index, array $usedBarbers): bool
    {
        if ($index >= count($candidateSets)) {
            return true;
        }

        foreach ($candidateSets[$index] as $barberId) {
            if (in_array($barberId, $usedBarbers, true)) {
                continue;
            }

            $usedBarbers[] = $barberId;

            if ($this->backtrackAllocation($candidateSets, $index + 1, $usedBarbers)) {
                return true;
            }

            array_pop($usedBarbers);
        }

        return false;
    }
}
