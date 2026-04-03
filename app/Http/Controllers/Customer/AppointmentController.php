<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Inertia\Inertia;
use Inertia\Response;

class AppointmentController extends Controller
{
    public function index(): Response
    {
        $appointments = Appointment::query()
            ->with(['barber.user', 'requestedBarber.user', 'services'])
            ->where('customer_id', request()->user()->id)
            ->latest('starts_at')
            ->get();

        return Inertia::render('Customer/Appointments/Index', [
            'appointments' => $appointments,
        ]);
    }
}
