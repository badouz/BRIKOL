<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'email' => 'admin@demo.com',
                'name' => 'Admin BRIKOL',
                'role' => User::ROLE_ADMIN,
                'phone' => '0600000001',
            ],
            [
                'email' => 'client@demo.com',
                'name' => 'Client Demo',
                'role' => User::ROLE_USER,
                'phone' => '0600000002',
            ],
            [
                'email' => 'artisan@demo.com',
                'name' => 'Youssef Plombier',
                'role' => User::ROLE_ARTISAN,
                'phone' => '0600000003',
            ],
            [
                'email' => 'agent@demo.com',
                'name' => 'Agent Terrain',
                'role' => User::ROLE_AGENT,
                'phone' => '0600000004',
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make('password'),
                    'role' => $account['role'],
                    'phone' => $account['phone'],
                    'language' => 'fr',
                    'status' => 'active',
                ]
            );
        }
    }
}
