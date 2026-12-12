<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Artisan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ArtisanCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach(Artisan::all() as $artisan) {
            $artisan->categories()->syncWithoutDetaching(
                Category::inRandomOrder()->limit(2)->pluck('id')->toArray()
            );
            
    }
}
}