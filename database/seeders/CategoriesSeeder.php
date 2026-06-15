<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Mathématiques',
                'slug' => 'mathematiques',
                'description' => 'Cours de mathématiques de tous niveaux',
                'icon' => '🔢',
                'order_index' => 1,
            ],
            [
                'name' => 'Informatique',
                'slug' => 'informatique',
                'description' => 'Programmation, développement web et logiciel',
                'icon' => '💻',
                'order_index' => 2,
            ],
            [
                'name' => 'Sciences',
                'slug' => 'sciences',
                'description' => 'Physique, chimie, biologie',
                'icon' => '🔬',
                'order_index' => 3,
            ],
            [
                'name' => 'Langues',
                'slug' => 'langues',
                'description' => 'Anglais, français, espagnol, etc.',
                'icon' => '🌍',
                'order_index' => 4,
            ],
            [
                'name' => 'Histoire & Géographie',
                'slug' => 'histoire-geographie',
                'description' => 'Histoire mondiale et géographie',
                'icon' => '📚',
                'order_index' => 5,
            ],
            [
                'name' => 'Arts & Créativité',
                'slug' => 'arts-creativite',
                'description' => 'Dessin, musique, design',
                'icon' => '🎨',
                'order_index' => 6,
            ],
        ];
        
        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }
    }
}
