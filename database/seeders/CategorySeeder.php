<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Électronique',
                'description' => 'Produits électroniques et appareils numériques',
                'is_active' => true,
            ],
            [
                'name' => 'Informatique',
                'description' => 'Ordinateurs, composants et périphériques',
                'is_active' => true,
            ],
            [
                'name' => 'Téléphonie',
                'description' => 'Smartphones, tablettes et accessoires',
                'is_active' => true,
            ],
            [
                'name' => 'Accessoires',
                'description' => 'Divers accessoires et pièces détachées',
                'is_active' => true,
            ],
            [
                'name' => 'Réseaux',
                'description' => 'Équipements réseau et connectivité',
                'is_active' => true,
            ],
            [
                'name' => 'Stockage',
                'description' => 'Disques durs, SSD et solutions de stockage',
                'is_active' => true,
            ],
            [
                'name' => 'Périphériques',
                'description' => 'Claviers, souris, imprimantes et autres',
                'is_active' => true,
            ],
            [
                'name' => 'Audio/Vidéo',
                'description' => 'Casques, haut-parleurs, écrans et projecteurs',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
