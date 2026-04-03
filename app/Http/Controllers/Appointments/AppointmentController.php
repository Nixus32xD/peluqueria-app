<?php

namespace App\Http\Controllers\Appointments;

use App\Actions\Appointments\AssignPendingAppointmentAction;
use App\Actions\Appointments\CancelAppointmentAction;
use App\Actions\Appointments\CompleteAppointmentAction;
use App\Actions\Appointments\CreateAppointmentAction;
use App\Enums\AppointmentStatus;
use App\Exceptions\AvailabilityException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Appointments\AssignPendingAppointmentRequest;
use App\Http\Requests\Appointments\CancelAppointmentRequest;
use App\Http\Requests\Appointments\UpdateAppointmentOutcomeRequest;
use App\Http\Requests\Booking\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\BarberProfile;
use App\Models\Service;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;

class AppointmentController extends Controller
{
    public function store(
        StoreAppointmentRequest $request,
        CreateAppointmentAction $createAppointmentAction,
    ): RedirectResponse {
        $this->authorize('create', Appointment::class);

        $services = Service::query()
            ->whereIn('id', $request->validated('services'))
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $barber = $request->validated('requested_barber_id')
            ? BarberProfile::query()->find($request->integer('requested_barber_id'))
            : null;

        try {
            $appointment = $createAppointmentAction->execute(
                $request->user(),
                $services,
                CarbonImmutable::parse($request->validated('starts_at')),
                $barber,
                $request->validated('notes'),
            );
        } catch (AvailabilityException $exception) {
            throw $exception->toValidationException();
        }

        return redirect()
            ->route('customer.appointments.index')
            ->with('success', $appointment->isPending()
                ? 'Tu solicitud quedo pendiente hasta asignacion.'
                : 'Tu turno quedo confirmado.');
    }

    public function assignPending(
        AssignPendingAppointmentRequest $request,
        Appointment $appointment,
        AssignPendingAppointmentAction $assignPendingAppointmentAction,
    ): RedirectResponse {
        $this->authorize('assign', $appointment);

        $barber = $request->filled('barber_id')
            ? BarberProfile::query()->findOrFail($request->integer('barber_id'))
            : $request->user()->barberProfile;

        if ($barber === null) {
            return back()->withErrors(['barber_id' => 'Debes seleccionar un peluquero.']);
        }

        try {
            $assignPendingAppointmentAction->execute($appointment, $barber, $request->user());
        } catch (AvailabilityException $exception) {
            throw $exception->toValidationException();
        }

        return back()->with('success', 'Turno asignado correctamente.');
    }

    public function cancel(
        CancelAppointmentRequest $request,
        Appointment $appointment,
        CancelAppointmentAction $cancelAppointmentAction,
    ): RedirectResponse {
        $this->authorize('cancel', $appointment);

        try {
            $cancelAppointmentAction->execute($appointment, $request->user(), $request->validated('reason'));
        } catch (AvailabilityException $exception) {
            throw $exception->toValidationException();
        }

        return back()->with('success', 'Turno cancelado.');
    }

    public function complete(
        UpdateAppointmentOutcomeRequest $request,
        Appointment $appointment,
        CompleteAppointmentAction $completeAppointmentAction,
    ): RedirectResponse {
        $this->authorize('complete', $appointment);

        try {
            $completeAppointmentAction->execute(
                $appointment,
                AppointmentStatus::from($request->validated('status')),
                $request->user(),
                $request->validated('reason'),
            );
        } catch (AvailabilityException $exception) {
            throw $exception->toValidationException();
        }

        return back()->with('success', 'Turno actualizado.');
    }
}
