<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpsertBarberRequest;
use App\Models\BarberProfile;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class BarberController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Barbers/Index', [
            'barbers' => BarberProfile::query()
                ->with(['user', 'services'])
                ->orderBy('sort_order')
                ->get(),
            'services' => Service::query()->where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function store(UpsertBarberRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $user = User::query()->create([
                'name' => $request->validated('name'),
                'email' => $request->validated('email'),
                'phone' => $request->validated('phone'),
                'password' => Hash::make($request->validated('password')),
                'is_active' => true,
            ]);

            $barber = BarberProfile::query()->create([
                'user_id' => $user->id,
                'display_name' => $request->validated('display_name'),
                'bio' => $request->validated('bio'),
                'color' => $request->validated('color') ?: '#0f766e',
                'accepts_pending_appointments' => $request->boolean('accepts_pending_appointments', true),
                'active' => $request->boolean('active', true),
                'sort_order' => $request->integer('sort_order', 0),
            ]);

            $barber->services()->sync($request->validated('service_ids'));
        });

        return back()->with('success', 'Peluquero creado.');
    }

    public function update(UpsertBarberRequest $request, BarberProfile $barber): RedirectResponse
    {
        DB::transaction(function () use ($request, $barber): void {
            $barber->user->update([
                'name' => $request->validated('name'),
                'email' => $request->validated('email'),
                'phone' => $request->validated('phone'),
                'is_active' => $request->boolean('active', true),
            ]);

            if ($request->filled('password')) {
                $barber->user->update([
                    'password' => Hash::make($request->validated('password')),
                ]);
            }

            $barber->update([
                'display_name' => $request->validated('display_name'),
                'bio' => $request->validated('bio'),
                'color' => $request->validated('color') ?: '#0f766e',
                'accepts_pending_appointments' => $request->boolean('accepts_pending_appointments'),
                'active' => $request->boolean('active'),
                'sort_order' => $request->integer('sort_order', 0),
            ]);

            $barber->services()->sync($request->validated('service_ids'));
        });

        return back()->with('success', 'Peluquero actualizado.');
    }
}
