<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateBusinessSettingsRequest;
use App\Models\BusinessSetting;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class BusinessSettingsController extends Controller
{
    public function edit(): Response
    {
        $settings = BusinessSetting::current()->load(['businessHours', 'dayExceptions']);

        return Inertia::render('Admin/Site/Edit', [
            'settings' => $settings,
            'businessHours' => $settings->businessHours,
            'dayExceptions' => $settings->dayExceptions->sortBy('exception_date')->values(),
        ]);
    }

    public function update(UpdateBusinessSettingsRequest $request): RedirectResponse
    {
        BusinessSetting::current()->update([
            ...$request->validated(),
            'auto_confirm_specific_barber' => $request->boolean('auto_confirm_specific_barber'),
        ]);

        return back()->with('success', 'Configuracion actualizada.');
    }
}
