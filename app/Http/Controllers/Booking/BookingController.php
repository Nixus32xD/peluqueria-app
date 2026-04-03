<?php

namespace App\Http\Controllers\Booking;

use App\Http\Controllers\Controller;
use App\Models\BarberProfile;
use App\Models\BusinessSetting;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    public function __invoke(Request $request): Response|RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.appointments.index');
        }

        if ($user->isBarber()) {
            return redirect()->route('barber.dashboard');
        }

        $selectedServiceIds = collect((array) $request->query('services', []))
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->unique()
            ->values()
            ->all();

        return Inertia::render('Booking/Index', [
            'settings' => BusinessSetting::current(),
            'services' => Service::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
            'barbers' => BarberProfile::query()
                ->with(['user:id,name', 'services:id'])
                ->where('active', true)
                ->orderBy('sort_order')
                ->get()
                ->map(fn (BarberProfile $barber) => [
                    'id' => $barber->id,
                    'display_name' => $barber->display_name,
                    'bio' => $barber->bio,
                    'color' => $barber->color,
                    'accepts_pending_appointments' => $barber->accepts_pending_appointments,
                    'service_ids' => $barber->services->pluck('id'),
                ]),
            'selectedServiceIds' => $selectedServiceIds,
            'selectedBarberId' => $request->query('barber_id') ? (int) $request->query('barber_id') : null,
        ]);
    }
}
