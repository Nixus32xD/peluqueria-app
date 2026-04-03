<?php

namespace App\Http\Controllers\Barber;

use App\Enums\AppointmentStatus;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $barber = request()->user()->barberProfile;

        abort_if($barber === null, 403);

        return Inertia::render('Barber/Dashboard', [
            'barber' => $barber->load('services'),
            'appointments' => Appointment::query()
                ->with(['customer', 'services'])
                ->where('barber_id', $barber->id)
                ->whereDate('starts_at', '>=', now()->toDateString())
                ->orderBy('starts_at')
                ->get(),
            'pendingAppointments' => Appointment::query()
                ->with(['customer', 'services', 'requestedBarber'])
                ->where('status', AppointmentStatus::Pending)
                ->where(function ($query) use ($barber): void {
                    $query
                        ->whereNull('barber_id')
                        ->orWhere('barber_id', $barber->id)
                        ->orWhere('requested_barber_id', $barber->id);
                })
                ->orderBy('starts_at')
                ->get(),
        ]);
    }
}
