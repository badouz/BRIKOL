<?php

namespace Database\Factories;

use App\Models\Artisan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Artisan>
 */
class ArtisanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        return [
            'user_id' => User::factory()->state(['role' => 'artisan']),

            'description' => fake()->paragraph(),
            'experience_years' => fake()->numberBetween(1,18),
            'photo' => null,
            'whatsapp_phone' => fake()->unique()->numerify("06########"),
            'is_verified' => fake()->randomElement([false,true]),
            'status' => fake()->randomElement(['pending','busy','avaliable','verified','blocked'])
        ];
    }
}
