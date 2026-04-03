<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusinessSetting extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'business_name',
        'tagline',
        'description',
        'address_line',
        'city',
        'state',
        'whatsapp_url',
        'instagram_url',
        'facebook_url',
        'map_url',
        'booking_cta_text',
        'landing_hero_title',
        'landing_hero_subtitle',
        'landing_about_title',
        'landing_about_body',
        'slot_interval_minutes',
        'booking_horizon_days',
        'min_notice_minutes',
        'cancellation_notice_minutes',
        'auto_confirm_specific_barber',
        'timezone',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'slot_interval_minutes' => 'integer',
            'booking_horizon_days' => 'integer',
            'min_notice_minutes' => 'integer',
            'cancellation_notice_minutes' => 'integer',
            'auto_confirm_specific_barber' => 'boolean',
        ];
    }

    public function businessHours(): HasMany
    {
        return $this->hasMany(BusinessHour::class);
    }

    public function dayExceptions(): HasMany
    {
        return $this->hasMany(BusinessDayException::class);
    }

    public static function current(): self
    {
        return static::query()->first() ?? static::query()->create([
            'business_name' => 'MOUSTACHE BARBER CLUB',
            'tagline' => 'Peluqueria con turnos online',
            'description' => 'Configura la informacion principal del negocio desde administracion.',
            'address_line' => 'Tropero Sosa',
            'city' => 'Maipu',
            'state' => 'Mendoza',
            'booking_cta_text' => 'Asignar turno',
            'landing_hero_title' => 'Reserva tu turno en MOUSTACHE BARBER CLUB',
            'landing_hero_subtitle' => 'Elige servicios, revisa horarios disponibles y confirma tu reserva.',
            'landing_about_title' => 'MOUSTACHE BARBER CLUB',
            'landing_about_body' => 'Agenda online para una peluqueria real, con horarios configurables por local y por peluquero.',
            'slot_interval_minutes' => 30,
            'booking_horizon_days' => 45,
            'min_notice_minutes' => 60,
            'cancellation_notice_minutes' => 180,
            'auto_confirm_specific_barber' => true,
            'timezone' => config('app.timezone'),
        ]);
    }
}
