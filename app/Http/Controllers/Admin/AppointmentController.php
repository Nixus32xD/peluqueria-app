<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AppointmentStatus;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\BarberProfile;
use Inertia\Inertia;
use Inertia\Response;

class AppointmentController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Appointments/Index', [
            'appointments' => Appointment::query()
                ->with(['customer', 'barber.user', 'requestedBarber.user', 'services'])
                ->latest('starts_at')
                ->get(),
            'pendingAppointments' => Appointment::query()
                ->with(['customer', 'requestedBarber.user', 'services'])
                ->where('status', AppointmentStatus::Pending)
                ->orderBy('starts_at')
                ->get(),
            'barbers' => BarberProfile::query()
                ->with('user:id,name')
                ->where('active', true)
                ->orderBy('sort_order')
                ->get(),
        ]);
    }
}
