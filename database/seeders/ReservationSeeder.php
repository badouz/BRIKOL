<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        $client = DB::table('users')->where('email', 'client@demo.com')->first();
        $profil = DB::table('artisan_profiles')->first();
        $service = DB::table('services')->first();

        $reservationId = DB::table('reservations')->insertGetId([
            'client_id' => $client->id,
            'artisan_profile_id' => $profil->id,
            'service_id' => $service->id,
            'date_reservation' => now()->addDay(),
            'description' => 'Fuite dans la salle de bain',
            'status' => 'en_attente',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('avis')->insert([
            'reservation_id' => $reservationId,
            'client_id' => $client->id,
            'artisan_profile_id' => $profil->id,
            'note' => 5,
            'commentaire' => 'Travail tres propre et rapide',
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }
}