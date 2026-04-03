<?php

namespace App\Http\Controllers\Barber;

use App\Http\Controllers\Controller;
use App\Http\Requests\Barber\UpdateBarberAvailabilityRequest;
use App\Models\BarberAvailability;
use App\Models\BarberBlock;
use App\Models\BarberProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class AvailabilityController extends Controller
{
    public function edit(): Response
    {
        $barber = request()->user()->barberProfile;

        abort_if($barber === null, 403);

        return Inertia::render('Barber/Availability/Edit', [
            'barber' => $barber->load(['availabilities', 'blocks']),
        ]);
    }

    public function update(UpdateBarberAvailabilityRequest $request): RedirectResponse
    {
        $barber = $request->user()->barberProfile;

        abort_if($barber === null, 403);

        DB::transaction(function () use ($request, $barber): void {
            $barber->availabilities()->delete();

            foreach ($request->validated('hours') as $day) {
                foreach ($day['intervals'] ?? [] as $interval) {
                    BarberAvailability::query()->create([
                        'barber_profile_id' => $barber->id,
                        'day_of_week' => $day['day_of_week'],
                        'starts_at' => $interval['starts_at'],
                        'ends_at' => $interval['ends_at'],
                        'is_active' => true,
                    ]);
                }
            }

            $barber->blocks()->delete();

            foreach ($request->validated('blocks', []) as $block) {
                BarberBlock::query()->create([
                    'barber_profile_id' => $barber->id,
                    'starts_at' => $block['starts_at'],
                    'ends_at' => $block['ends_at'],
                    'reason' => $block['reason'] ?? null,
                ]);
            }
        });

        return back()->with('success', 'Disponibilidad actualizada.');
    }
}
