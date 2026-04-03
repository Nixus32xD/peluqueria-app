<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateBusinessDayExceptionsRequest;
use App\Models\BusinessSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class BusinessDayExceptionController extends Controller
{
    public function update(UpdateBusinessDayExceptionsRequest $request): RedirectResponse
    {
        $settings = BusinessSetting::current();

        DB::transaction(function () use ($request, $settings): void {
            $settings->dayExceptions()->delete();

            foreach ($request->validated('exceptions') as $exception) {
                $settings->dayExceptions()->create([
                    'exception_date' => $exception['exception_date'],
                    'is_closed' => (bool) $exception['is_closed'],
                    'opens_at' => $exception['is_closed'] ? null : $exception['opens_at'],
                    'closes_at' => $exception['is_closed'] ? null : $exception['closes_at'],
                    'reason' => $exception['reason'] ?: null,
                ]);
            }
        });

        return back()->with('success', 'Excepciones del local actualizadas.');
    }
}
