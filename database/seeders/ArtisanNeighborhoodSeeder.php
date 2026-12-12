<?php

namespace Database\Seeders;

use App\Models\Neighborhood;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Artisan;

class ArtisanNeighborhoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach(Artisan::all() as $artisan) {
          $artisan->neighborhoods()->syncWithoutDetaching(
            Neighborhood::inRandomOrder()->limit(3)->pluck('id')->toArray()
          );
          
    }
}
}
