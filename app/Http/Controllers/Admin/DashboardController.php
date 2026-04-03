<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AppointmentStatus;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\BarberProfile;
use App\Models\Promotion;
use App\Models\Service;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'today' => Appointment::query()->whereDate('starts_at', now()->toDateString())->count(),
                'pending' => Appointment::query()->where('status', AppointmentStatus::Pending)->count(),
                'confirmed' => Appointment::query()->where('status', AppointmentStatus::Confirmed)->count(),
                'barbers' => BarberProfile::query()->where('active', true)->count(),
                'services' => Service::query()->where('is_active', true)->count(),
                'promotions' => Promotion::query()->where('is_active', true)->count(),
            ],
            'nextAppointments' => Appointment::query()
                ->with(['customer', 'barber.user', 'services'])
                ->whereDate('starts_at', '>=', now()->toDateString())
                ->orderBy('starts_at')
                ->limit(12)
                ->get(),
        ]);
    }
}
