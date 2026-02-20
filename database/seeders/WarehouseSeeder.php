<?php

namespace Database\Seeders;

use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class WarehouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $warehouses = [
            [
                'name' => 'Entrepôt Principal',
                'location' => 'Dakar',
                'address' => '123 Rue de la Liberté, Dakar, Sénégal',
                'phone' => '+221 33 123 45 67',
                'email' => 'principal@infinity-service.com',
                'is_active' => true,
                'is_default' => true,
            ],
            [
                'name' => 'Entrepôt Nord',
                'location' => 'Pikine',
                'address' => 'Zone Industrielle de Pikine, Dakar, Sénégal',
                'phone' => '+221 33 234 56 78',
                'email' => 'nord@infinity-service.com',
                'is_active' => true,
                'is_default' => false,
            ],
            [
                'name' => 'Entrepôt Sud',
                'location' => 'Thiaroye',
                'address' => 'Zone Industrielle de Thiaroye, Dakar, Sénégal',
                'phone' => '+221 33 345 67 89',
                'email' => 'sud@infinity-service.com',
                'is_active' => true,
                'is_default' => false,
            ],
            [
                'name' => 'Entrepôt Centre',
                'location' => 'Point E',
                'address' => 'Avenue Cheikh Anta Diop, Point E, Dakar',
                'phone' => '+221 33 456 78 90',
                'email' => 'centre@infinity-service.com',
                'is_active' => true,
                'is_default' => false,
            ],
        ];

        foreach ($warehouses as $warehouse) {
            Warehouse::create($warehouse);
        }
    }
}
