<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name_fr' => 'Plomberie', 'name_ar' => 'السباكة', 'slug' => 'plomberie', 'icon' => '🔧', 'display_order' => 1, 'active' => true],
            ['name_fr' => 'Électricité', 'name_ar' => 'الكهرباء', 'slug' => 'electricite', 'icon' => '⚡', 'display_order' => 2, 'active' => true],
            ['name_fr' => 'Peinture', 'name_ar' => 'الصباغة', 'slug' => 'peinture', 'icon' => '🎨', 'display_order' => 3, 'active' => true],
            ['name_fr' => 'Maçonnerie', 'name_ar' => 'البناء', 'slug' => 'maconnerie', 'icon' => '🧱', 'display_order' => 4, 'active' => true],
            ['name_fr' => 'Menuiserie', 'name_ar' => 'النجارة', 'slug' => 'menuiserie', 'icon' => '🔨', 'display_order' => 5, 'active' => true],
            ['name_fr' => 'Climatisation', 'name_ar' => 'التكييف', 'slug' => 'climatisation', 'icon' => '❄️', 'display_order' => 6, 'active' => false],
        ];

        foreach ($categories as $data) {
            Category::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
