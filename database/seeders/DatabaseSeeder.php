<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Artisan;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call([
            CategorySeeder::class,
            CitySeeder::class,
            NeighborhoodSeeder::class,
            UserSeeder::class,
            ArtisanSeeder::class,
            ArtisanCategorySeeder::class,
            ArtisanNeighborhoodSeeder::class,
            ServiceSeeder::class,
            BookingSeeder::class,
            ReviewSeeder::class,
        ]);
    }
}
