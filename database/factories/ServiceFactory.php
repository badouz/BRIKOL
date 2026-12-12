<?php

namespace Database\Factories;

use App\Models\Artisan;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->name(),
            'description' => fake()->paragraph(),
            'price' => fake()->randomFloat(2,0,5000),
            'artisan_id' => Artisan::where('is_verified',true)->inRandomOrder()->value('id'),
        ];
    }
}
