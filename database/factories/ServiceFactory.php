<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'description' => fake()->sentence(),
            'duration_minutes' => fake()->randomElement([20, 30, 45, 60]),
            'buffer_minutes' => 0,
            'price' => fake()->randomElement([4500, 6500, 8000, 12000]),
            'is_active' => true,
            'sort_order' => 1,
        ];
    }
}
