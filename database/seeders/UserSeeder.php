<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Client Demo',
                'email' => 'client@demo.com',
                'password' => Hash::make('password'),
                'telephone' => '0600000001',
                'role' => 'client',
                'langue' => 'fr',
                'statut' => 'actif',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'Artisan Demo',
                'email' => 'artisan@demo.com',
                'password' => Hash::make('password'),
                'telephone' => '0600000002',
                'role' => 'artisan',
                'langue' => 'fr',
                'statut' => 'actif',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'Admin Demo',
                'email' => 'admin@demo.com',
                'password' => Hash::make('password'),
                'telephone' => '0600000003',
                'role' => 'admin',
                'langue' => 'fr',
                'statut' => 'actif',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'Agent Terrain',
                'email' => 'agent@demo.com',
                'password' => Hash::make('password'),
                'telephone' => '0600000004',
                'role' => 'agent',
                'langue' => 'fr',
                'statut' => 'actif',
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);
    }
}