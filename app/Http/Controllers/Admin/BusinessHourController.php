<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateBusinessHoursRequest;
use App\Models\BusinessHour;
use App\Models\BusinessSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class BusinessHourController extends Controller
{
    public function update(UpdateBusinessHoursRequest $request): RedirectResponse
    {
        $settings = BusinessSetting::current();

        DB::transaction(function () use ($request, $settings): void {
            $settings->businessHours()->delete();

            foreach ($request->validated('hours') as $day) {
                foreach ($day['intervals'] ?? [] as $index => $interval) {
                    BusinessHour::query()->create([
                        'business_setting_id' => $settings->id,
                        'day_of_week' => $day['day_of_week'],
                        'opens_at' => $interval['opens_at'],
                        'closes_at' => $interval['closes_at'],
                        'is_active' => true,
                        'sort_order' => $index,
                    ]);
                }
            }
        });

        return back()->with('success', 'Horarios del local actualizados.');
    }
}
