<?php

namespace Database\Seeders;

use App\Models\BarberAvailability;
use App\Models\BarberProfile;
use App\Models\BusinessHour;
use App\Models\BusinessSetting;
use App\Models\Promotion;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MostacheSeeder extends Seeder
{
    public function run(): void
    {
        $settings = BusinessSetting::query()->updateOrCreate(
            ['id' => 1],
            [
                'business_name' => 'MOUSTACHE BARBER CLUB',
                'tagline' => 'Peluqueria de barrio con agenda online simple.',
                'description' => 'MOUSTACHE BARBER CLUB es una barberia en Tropero Sosa, Maipu, Mendoza, pensada para resolver turnos rapido y mantener una agenda clara para clientes, peluqueros y administracion.',
                'address_line' => 'Tropero Sosa',
                'city' => 'Maipu',
                'state' => 'Mendoza',
                'whatsapp_url' => 'https://wa.me/5492610000000',
            'instagram_url' => 'https://instagram.com/moustachebarberos',
                'map_url' => 'https://maps.google.com/?q=Tropero+Sosa+Maipu+Mendoza',
                'booking_cta_text' => 'Asignar turno',
                'landing_hero_title' => 'Tu turno en MOUSTACHE BARBER CLUB, sin vueltas.',
                'landing_hero_subtitle' => 'Reserva online, elige peluquero si quieres y consulta precios, promos y horarios reales del local.',
                'landing_about_title' => 'MOUSTACHE BARBER CLUB',
                'landing_about_body' => 'La web publica muestra precios y promociones. El sistema interno permite administrar horarios del local, disponibilidades individuales y turnos pendientes para asignacion manual.',
                'slot_interval_minutes' => 30,
                'booking_horizon_days' => 45,
                'min_notice_minutes' => 60,
                'cancellation_notice_minutes' => 180,
                'auto_confirm_specific_barber' => true,
                'timezone' => 'America/Argentina/Mendoza',
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'admin@mostache.test'],
            [
                'name' => 'Dueno Moustache Barber Club',
                'phone' => '2615550100',
                'password' => Hash::make('password'),
                'is_admin' => true,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        $barbers = collect([
            [
                'email' => 'nico@mostache.test',
                'name' => 'Nicolas Rivero',
                'display_name' => 'Nico',
                'phone' => '2615550101',
                'color' => '#0f766e',
                'sort_order' => 1,
            ],
            [
                'email' => 'facu@mostache.test',
                'name' => 'Facundo Perez',
                'display_name' => 'Facu',
                'phone' => '2615550102',
                'color' => '#b45309',
                'sort_order' => 2,
            ],
            [
                'email' => 'abril@mostache.test',
                'name' => 'Abril Sosa',
                'display_name' => 'Abril',
                'phone' => '2615550103',
                'color' => '#9f1239',
                'sort_order' => 3,
            ],
        ])->map(function (array $barberData): BarberProfile {
            $user = User::query()->updateOrCreate(
                ['email' => $barberData['email']],
                [
                    'name' => $barberData['name'],
                    'phone' => $barberData['phone'],
                    'password' => Hash::make('password'),
                    'is_admin' => false,
                    'is_active' => true,
                    'email_verified_at' => now(),
                ],
            );

            return BarberProfile::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'display_name' => $barberData['display_name'],
                    'bio' => 'Especialista en corte, barba y atencion personalizada.',
                    'color' => $barberData['color'],
                    'accepts_pending_appointments' => true,
                    'sort_order' => $barberData['sort_order'],
                    'active' => true,
                ],
            );
        });

        $services = collect([
            [
                'name' => 'Corte clasico',
                'description' => 'Corte tradicional con terminaciones y peinado.',
                'duration_minutes' => 45,
                'buffer_minutes' => 0,
                'price' => 8500,
                'sort_order' => 1,
            ],
            [
                'name' => 'Barba',
                'description' => 'Perfilado y cuidado de barba.',
                'duration_minutes' => 30,
                'buffer_minutes' => 0,
                'price' => 6500,
                'sort_order' => 2,
            ],
            [
                'name' => 'Corte + barba',
                'description' => 'Servicio completo de corte y barba.',
                'duration_minutes' => 75,
                'buffer_minutes' => 0,
                'price' => 14000,
                'sort_order' => 3,
            ],
            [
                'name' => 'Perfilado express',
                'description' => 'Repaso rapido para mantener forma y prolijidad.',
                'duration_minutes' => 20,
                'buffer_minutes' => 0,
                'price' => 4500,
                'sort_order' => 4,
            ],
        ])->map(fn (array $service) => Service::query()->updateOrCreate(
            ['slug' => Str::slug($service['name'])],
            $service + ['is_active' => true],
        ));

        $barbers->each(function (BarberProfile $barber) use ($services): void {
            $barber->services()->sync($services->pluck('id')->all());
        });

        $settings->businessHours()->delete();

        collect([
            1 => [['09:00:00', '13:00:00'], ['16:00:00', '20:00:00']],
            2 => [['09:00:00', '13:00:00'], ['16:00:00', '20:00:00']],
            3 => [['09:00:00', '13:00:00'], ['16:00:00', '20:00:00']],
            4 => [['09:00:00', '19:00:00']],
            5 => [['09:00:00', '19:00:00']],
            6 => [['09:00:00', '19:00:00']],
        ])->each(function (array $intervals, int $dayOfWeek) use ($settings): void {
            foreach ($intervals as $sortOrder => [$start, $end]) {
                BusinessHour::query()->create([
                    'business_setting_id' => $settings->id,
                    'day_of_week' => $dayOfWeek,
                    'opens_at' => $start,
                    'closes_at' => $end,
                    'is_active' => true,
                    'sort_order' => $sortOrder,
                ]);
            }
        });

        $barbers->each(function (BarberProfile $barber, int $index): void {
            $barber->availabilities()->delete();

            $weeklyConfig = [
                1 => [['09:00:00', '13:00:00'], ['16:00:00', '20:00:00']],
                2 => [['09:00:00', '13:00:00'], ['16:00:00', '20:00:00']],
                3 => [['09:00:00', '13:00:00'], ['16:00:00', '20:00:00']],
                4 => [['09:00:00', '19:00:00']],
                5 => [['09:00:00', '19:00:00']],
                6 => [['09:00:00', '19:00:00']],
            ];

            if ($index === 1) {
                $weeklyConfig[2] = [['10:00:00', '13:00:00'], ['16:00:00', '20:00:00']];
            }

            if ($index === 2) {
                $weeklyConfig[1] = [];
                $weeklyConfig[6] = [['10:00:00', '18:00:00']];
            }

            foreach ($weeklyConfig as $dayOfWeek => $intervals) {
                foreach ($intervals as [$start, $end]) {
                    BarberAvailability::query()->create([
                        'barber_profile_id' => $barber->id,
                        'day_of_week' => $dayOfWeek,
                        'starts_at' => $start,
                        'ends_at' => $end,
                        'is_active' => true,
                    ]);
                }
            }
        });

        Promotion::query()->updateOrCreate(
            ['title' => 'Martes de barba'],
            [
                'subtitle' => 'Promocion de media semana',
                'body' => 'Todos los martes, servicio de barba con precio especial para reservas online.',
                'starts_on' => now()->toDateString(),
                'ends_on' => now()->addMonths(3)->toDateString(),
                'cta_label' => 'Reservar ahora',
                'cta_url' => '/reservar',
                'is_active' => true,
                'sort_order' => 1,
            ],
        );
    }
}
