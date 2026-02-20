<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'TechWorld Distribution',
                'code' => 'TWD001',
                'email' => 'contact@techworld-dist.com',
                'phone' => '+221 77 123 45 67',
                'address' => 'Algeria, Alger',
                'contact_person' => 'Mohamed Ali',
                'is_active' => true,
            ],
            [
                'name' => 'Global Tech Supplies',
                'code' => 'GTS002',
                'email' => 'sales@globaltechsn.com',
                'phone' => '+221 76 234 56 78',
                'address' => 'Maroc, Casablanca',
                'contact_person' => 'Fatima Zahra',
                'is_active' => true,
            ],
            [
                'name' => 'EuroTech Partners',
                'code' => 'ETP003',
                'email' => 'info@eurotech-partners.fr',
                'phone' => '+33 1 23 45 67 89',
                'address' => 'France, Paris',
                'contact_person' => 'Jean Pierre',
                'is_active' => true,
            ],
            [
                'name' => 'Asia Electronics Co.',
                'code' => 'AEC004',
                'email' => 'export@asiaelectronics.cn',
                'phone' => '+86 21 1234 5678',
                'address' => 'Chine, Shanghai',
                'contact_person' => 'Li Wei',
                'is_active' => true,
            ],
            [
                'name' => 'Sénégal Tech Import',
                'code' => 'STI005',
                'email' => 'contact@senegaltech.sn',
                'phone' => '+221 33 890 12 34',
                'address' => 'Sénégal, Dakar',
                'contact_person' => 'Moussa Diop',
                'is_active' => true,
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}
