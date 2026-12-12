<?php

namespace Database\Factories;

use App\Models\Artisan;
use App\Models\Booking;
use App\Models\Neighorhood;

use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Service;
use App\Models\Neighborhood;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $service = Service::inRandomOrder()->first();
        $artisan_id = $service->artisan_id;
        $service_id = $service->id;
        
        return [
            'client_id' => User::where('role','client')->inRandomOrder()->value('id'),
            'artisan_id' => $artisan_id,
            'service_id' => $service_id,
            'neighborhood_id' => Neighborhood::factory(),
            'description' => fake()->paragraph(),
            'address' => fake()->address(),
            'scheduled_at' => fake()->date(),
            'status' => fake()->randomElement(['pending','accepted','refeused','completed','working'])
        ];
    }
}
