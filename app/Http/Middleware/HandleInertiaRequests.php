<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user()?->loadMissing('barberProfile:id,user_id,active');

        $sharedUser = null;

        if ($user !== null) {
            $isAdmin = $user->isAdmin();
            $isBarber = $user->isBarber();

            $sharedUser = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'email_verified_at' => $user->email_verified_at,
                'is_admin' => $isAdmin,
                'is_barber' => $isBarber,
                'barber_profile_id' => $user->barberProfile?->id,
                'primary_role' => $isAdmin ? 'admin' : ($isBarber ? 'barber' : 'customer'),
                'dashboard_route' => $isAdmin
                    ? route('admin.dashboard')
                    : ($isBarber ? route('barber.dashboard') : route('customer.appointments.index')),
            ];
        }

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $sharedUser,
            ],
        ];
    }
}
