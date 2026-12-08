<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VilleSeeder extends Seeder
{
    public function run(): void
    {
        $benGuerir = DB::table('villes')->insertGetId(['nom' => 'Ben Guerir', 'created_at' => now(), 'updated_at' => now()]);
        $marrakech = DB::table('villes')->insertGetId(['nom' => 'Marrakech', 'created_at' => now(), 'updated_at' => now()]);
        $casablanca = DB::table('villes')->insertGetId(['nom' => 'Casablanca', 'created_at' => now(), 'updated_at' => now()]);

        DB::table('quartiers')->insert([
            ['ville_id' => $benGuerir, 'nom' => 'Centre', 'created_at' => now(), 'updated_at' => now()],
            ['ville_id' => $benGuerir, 'nom' => 'Hay Al Massira', 'created_at' => now(), 'updated_at' => now()],
            ['ville_id' => $marrakech, 'nom' => 'Gueliz', 'created_at' => now(), 'updated_at' => now()],
            ['ville_id' => $casablanca, 'nom' => 'Maarif', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}