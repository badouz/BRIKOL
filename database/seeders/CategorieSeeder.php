<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorieSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            ['nom' => 'Plomberie', 'description' => 'Reparation fuites et installation sanitaire', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Electricite', 'description' => 'Installation et reparation electrique', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Menuiserie', 'description' => 'Bois, portes et meubles', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Peinture', 'description' => 'Peinture interieure et exterieure', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}