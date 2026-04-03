<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBusinessSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'business_name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'address_line' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'state' => ['required', 'string', 'max:255'],
            'whatsapp_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'map_url' => ['nullable', 'url', 'max:255'],
            'booking_cta_text' => ['required', 'string', 'max:255'],
            'landing_hero_title' => ['required', 'string', 'max:255'],
            'landing_hero_subtitle' => ['nullable', 'string'],
            'landing_about_title' => ['nullable', 'string', 'max:255'],
            'landing_about_body' => ['nullable', 'string'],
            'slot_interval_minutes' => ['required', 'integer', 'min:5', 'max:120'],
            'booking_horizon_days' => ['required', 'integer', 'min:1', 'max:365'],
            'min_notice_minutes' => ['required', 'integer', 'min:0', 'max:10080'],
            'cancellation_notice_minutes' => ['required', 'integer', 'min:0', 'max:10080'],
            'auto_confirm_specific_barber' => ['nullable', 'boolean'],
            'timezone' => ['required', 'timezone'],
        ];
    }
}
