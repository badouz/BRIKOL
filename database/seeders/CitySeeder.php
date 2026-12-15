<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Neighborhood;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $city = City::firstOrCreate(['name' => 'Ben Guerir']);

        $neighborhoods = [
            'Hay Al Amal',
            'Hay Al Qods',
            'Hay Al Massira',
            'Centre Ville',
            'Hay Al Jadid',
        ];

        foreach ($neighborhoods as $name) {
            Neighborhood::firstOrCreate([
                'city_id' => $city->id,
                'name' => $name,
            ]);
        }
    }
}
