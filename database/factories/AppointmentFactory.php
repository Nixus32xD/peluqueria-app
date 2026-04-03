<?php

namespace Database\Factories;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    protected $model = Appointment::class;

    public function definition(): array
    {
        $start = now()->addDay()->setTime(10, 0);
        $end = (clone $start)->addMinutes(45);

        return [
            'customer_id' => User::factory(),
            'status' => AppointmentStatus::Pending,
            'starts_at' => $start,
            'ends_at' => $end,
            'total_duration_minutes' => 45,
            'total_price' => 8500,
            'customer_name_snapshot' => fake()->name(),
            'customer_email_snapshot' => fake()->safeEmail(),
            'customer_phone_snapshot' => fake()->numerify('26155#####'),
        ];
    }
}
