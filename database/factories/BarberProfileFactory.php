<?php

namespace Database\Factories;

use App\Models\BarberProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BarberProfile>
 */
class BarberProfileFactory extends Factory
{
    protected $model = BarberProfile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'display_name' => fake()->firstName(),
            'bio' => fake()->sentence(),
            'color' => '#0f766e',
            'accepts_pending_appointments' => true,
            'sort_order' => 1,
            'active' => true,
        ];
    }
}
