<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categorie;

class CategorieSeeder extends Seeder
{
    public function run(): void
    {
        Categorie::create([
            'libelle_fr' => 'Plombier',
            'libelle_ar' => 'سباك',
            'icone' => '🔧',
            'ordre' => 1,
            'actif' => true,
        ]);

        Categorie::create([
            'libelle_fr' => 'Électricien',
            'libelle_ar' => 'كهربائي',
            'icone' => '⚡',
            'ordre' => 2,
            'actif' => true,
        ]);

        Categorie::create([
            'libelle_fr' => 'Menuisier',
            'libelle_ar' => 'نجار',
            'icone' => '🪚',
            'ordre' => 3,
            'actif' => true,
        ]);

        Categorie::create([
            'libelle_fr' => 'Peintre',
            'libelle_ar' => 'صباغ',
            'icone' => '🎨',
            'ordre' => 4,
            'actif' => true,
        ]);

        Categorie::create([
            'libelle_fr' => 'Climatisation',
            'libelle_ar' => 'تكييف',
            'icone' => '❄️',
            'ordre' => 5,
            'actif' => false,
        ]);
    }
}