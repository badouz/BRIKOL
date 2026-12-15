<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            VilleSeeder::class,
            CategorieSeeder::class,
            UserSeeder::class,
            ArtisanSeeder::class,
            ReservationSeeder::class,
            CitySeeder::class,
        ]);
    }
}