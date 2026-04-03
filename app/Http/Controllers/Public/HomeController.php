<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BarberProfile;
use App\Models\BusinessSetting;
use App\Models\Promotion;
use App\Models\Service;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        $settings = BusinessSetting::current();

        return Inertia::render('Public/Home', [
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
            'settings' => $settings,
            'services' => Service::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
            'promotions' => Promotion::query()
                ->active()
                ->orderBy('sort_order')
                ->get(),
            'barbers' => BarberProfile::query()
                ->with('services:id')
                ->where('active', true)
                ->orderBy('sort_order')
                ->get()
                ->map(fn (BarberProfile $barber) => [
                    'id' => $barber->id,
                    'display_name' => $barber->display_name,
                    'bio' => $barber->bio,
                    'color' => $barber->color,
                    'services' => $barber->services->pluck('id'),
                ]),
        ]);
    }
}
