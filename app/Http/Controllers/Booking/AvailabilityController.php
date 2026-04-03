<?php

namespace App\Http\Controllers\Booking;

use App\Actions\Appointments\ListAvailableSlotsAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\ListAvailabilityRequest;
use App\Models\BarberProfile;
use App\Models\Service;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;

class AvailabilityController extends Controller
{
    public function __invoke(
        ListAvailabilityRequest $request,
        ListAvailableSlotsAction $listAvailableSlotsAction,
    ): JsonResponse {
        $services = Service::query()
            ->whereIn('id', $request->validated('services'))
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $barber = $request->validated('barber_id')
            ? BarberProfile::query()->find($request->integer('barber_id'))
            : null;

        return response()->json([
            'slots' => $listAvailableSlotsAction->execute(
                CarbonImmutable::parse($request->string('date')),
                $services,
                $barber,
            ),
        ]);
    }
}
