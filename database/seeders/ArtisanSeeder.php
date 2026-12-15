<?php

namespace Database\Seeders;

use App\Models\Artisan;
use App\Models\Category;
use App\Models\Neighborhood;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ArtisanSeeder extends Seeder
{
    public function run(): void
    {
        $plumbing = Category::where('slug', 'plomberie')->first();
        $electricity = Category::where('slug', 'electricite')->first();
        $neighborhoods = Neighborhood::take(3)->pluck('id');

        $approvedUser = User::where('email', 'artisan@demo.com')->first();
        if ($approvedUser) {
            $artisan = Artisan::updateOrCreate(
                ['user_id' => $approvedUser->id],
                [
                    'metier' => 'Plombier',
                    'description' => 'Dépannage sanitaire, recherche de fuites et installation chauffe-eau à Ben Guerir.',
                    'experience' => 7,
                    'validation_status' => Artisan::STATUS_APPROVED,
                    'verified' => true,
                    'average_rating' => 4.80,
                    'whatsapp_number' => '0600000003',
                ]
            );

            if ($plumbing) {
                $artisan->categories()->syncWithoutDetaching([$plumbing->id]);
            }
            if ($neighborhoods->isNotEmpty()) {
                $artisan->neighborhoods()->syncWithoutDetaching($neighborhoods->all());
            }

            Service::firstOrCreate(
                ['artisan_id' => $artisan->id, 'title' => 'Réparation fuite d\'eau'],
                ['description' => 'Intervention rapide sur robinetterie et tuyauterie.', 'price' => 150.00]
            );
            Service::firstOrCreate(
                ['artisan_id' => $artisan->id, 'title' => 'Installation chauffe-eau'],
                ['description' => 'Pose complète et vérification sécurité.', 'price' => null]
            );
        }

        $pendingUser = User::updateOrCreate(
            ['email' => 'artisan.attente@demo.com'],
            [
                'name' => 'Karim Électricien',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ARTISAN,
                'phone' => '0600000005',
                'language' => 'fr',
                'status' => 'active',
            ]
        );

        $pendingArtisan = Artisan::updateOrCreate(
            ['user_id' => $pendingUser->id],
            [
                'metier' => 'Électricien',
                'description' => 'Installation tableau électrique et dépannage domestique.',
                'experience' => 4,
                'validation_status' => Artisan::STATUS_PENDING,
                'verified' => false,
                'average_rating' => 0.00,
                'whatsapp_number' => '0600000005',
            ]
        );

        if ($electricity) {
            $pendingArtisan->categories()->syncWithoutDetaching([$electricity->id]);
        }
        if ($neighborhoods->isNotEmpty()) {
            $pendingArtisan->neighborhoods()->syncWithoutDetaching([$neighborhoods->first()]);
        }
    }
}
