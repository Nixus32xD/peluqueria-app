<?php

namespace Database\Factories;

use App\Models\BusinessSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BusinessSetting>
 */
class BusinessSettingFactory extends Factory
{
    protected $model = BusinessSetting::class;

    public function definition(): array
    {
        return [
            'business_name' => 'MOUSTACHE BARBER CLUB',
            'tagline' => 'Peluqueria con agenda online',
            'description' => 'Descripcion de prueba',
            'address_line' => 'Tropero Sosa',
            'city' => 'Maipu',
            'state' => 'Mendoza',
            'booking_cta_text' => 'Asignar turno',
            'landing_hero_title' => 'Reserva facil',
            'landing_hero_subtitle' => 'Tu turno online.',
            'landing_about_title' => 'Sobre MOUSTACHE BARBER CLUB',
            'landing_about_body' => 'Texto de prueba',
            'slot_interval_minutes' => 30,
            'booking_horizon_days' => 45,
            'min_notice_minutes' => 60,
            'cancellation_notice_minutes' => 180,
            'auto_confirm_specific_barber' => true,
            'timezone' => 'America/Argentina/Mendoza',
        ];
    }
}
