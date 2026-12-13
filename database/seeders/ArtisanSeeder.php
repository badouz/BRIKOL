<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArtisanSeeder extends Seeder
{
    public function run(): void
    {
        $artisanUser = DB::table('users')->where('email', 'artisan@demo.com')->first();
        $categorie = DB::table('categories')->where('libelle_fr', 'Plombier')->first() 
                     ?? DB::table('categories')->first();
        $ville = DB::table('villes')->where('nom', 'Ben Guerir')->first() 
                 ?? DB::table('villes')->first();
        $quartier = DB::table('quartiers')->where('nom', 'Centre')->first() 
                    ?? DB::table('quartiers')->first();

        $profilId = DB::table('artisan_profiles')->insertGetId([
            'user_id' => $artisanUser->id,
            'category_id' => $categorie->id,
            'ville_id' => $ville->id,
            'quartier_id' => $quartier->id,
            'description' => 'Plombier avec 5 ans d experience a Ben Guerir',
            'experience' => 5,
            'est_verifie' => true,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('services')->insert([
            'artisan_profile_id' => $profilId,
            'category_id' => $categorie->id,
            'nom' => 'Reparation fuite',
            'description' => 'Reparation rapide des fuites d eau',
            'prix' => 150.00,
            'status' => 'active',
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }
}