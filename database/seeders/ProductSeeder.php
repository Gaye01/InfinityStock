<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use App\Models\Warehouse;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();
        $warehouses = Warehouse::all();
        $suppliers = Supplier::all();

        if ($categories->isEmpty() || $warehouses->isEmpty() || $suppliers->isEmpty()) {
            $this->command->warn('Please run CategorySeeder, WarehouseSeeder, and SupplierSeeder first.');
            return;
        }

        $products = [
            // Electronics
            [
                'name' => 'MacBook Pro 14" M3',
                'sku' => 'ELEC-MBP-M3-001',
                'barcode' => '1234567890123',
                'description' => 'Apple MacBook Pro 14 pouces avec chip M3, 16GB RAM, 512GB SSD',
                'category_id' => $categories->where('name', 'Informatique')->first()->id,
                'supplier_id' => $suppliers->random()->id,
                'warehouse_id' => $warehouses->where('is_default', true)->first()->id,
                'purchase_price' => 1500.00,
                'selling_price' => 1899.00,
                'quantity' => 25,
                'alert_threshold' => 5,
                'unit' => 'piece',
                'min_stock' => 5,
                'max_stock' => 50,
                'is_active' => true,
            ],
            [
                'name' => 'iPhone 15 Pro 256GB',
                'sku' => 'PHONE-IP15P-256-001',
                'barcode' => '1234567890124',
                'description' => 'Apple iPhone 15 Pro, 256GB, Titan Gray',
                'category_id' => $categories->where('name', 'Téléphonie')->first()->id,
                'supplier_id' => $suppliers->random()->id,
                'warehouse_id' => $warehouses->random()->id,
                'purchase_price' => 850.00,
                'selling_price' => 1099.00,
                'quantity' => 50,
                'alert_threshold' => 10,
                'unit' => 'piece',
                'min_stock' => 10,
                'max_stock' => 100,
                'is_active' => true,
            ],
            // IT Equipment
            [
                'name' => 'Dell UltraSharp U2723QE',
                'sku' => 'MON-DELL-U27-001',
                'barcode' => '1234567890125',
                'description' => 'Dell UltraSharp 27" 4K USB-C Hub Monitor',
                'category_id' => $categories->where('name', 'Périphériques')->first()->id,
                'supplier_id' => $suppliers->random()->id,
                'warehouse_id' => $warehouses->random()->id,
                'purchase_price' => 450.00,
                'selling_price' => 599.00,
                'quantity' => 30,
                'alert_threshold' => 5,
                'unit' => 'piece',
                'min_stock' => 5,
                'max_stock' => 60,
                'is_active' => true,
            ],
            [
                'name' => 'Samsung 990 PRO 2TB',
                'sku' => 'STOR-SAM-990-2T',
                'barcode' => '1234567890126',
                'description' => 'Samsung 990 PRO NVMe M.2 SSD 2TB',
                'category_id' => $categories->where('name', 'Stockage')->first()->id,
                'supplier_id' => $suppliers->random()->id,
                'warehouse_id' => $warehouses->random()->id,
                'purchase_price' => 150.00,
                'selling_price' => 199.00,
                'quantity' => 100,
                'alert_threshold' => 20,
                'unit' => 'piece',
                'min_stock' => 20,
                'max_stock' => 200,
                'is_active' => true,
            ],
            // Networking
            [
                'name' => 'Cisco Catalyst 9200L',
                'sku' => 'NET-CISC-9200-01',
                'barcode' => '1234567890127',
                'description' => 'Cisco Catalyst 9200L 24-port 4G Network Switch',
                'category_id' => $categories->where('name', 'Réseaux')->first()->id,
                'supplier_id' => $suppliers->random()->id,
                'warehouse_id' => $warehouses->random()->id,
                'purchase_price' => 2500.00,
                'selling_price' => 3200.00,
                'quantity' => 8,
                'alert_threshold' => 2,
                'unit' => 'piece',
                'min_stock' => 2,
                'max_stock' => 20,
                'is_active' => true,
            ],
            // Accessories
            [
                'name' => 'Logitech MX Master 3S',
                'sku' => 'ACC-LOGI-MXM3S',
                'barcode' => '1234567890128',
                'description' => 'Logitech MX Master 3S Souris Sans Fil',
                'category_id' => $categories->where('name', 'Accessoires')->first()->id,
                'supplier_id' => $suppliers->random()->id,
                'warehouse_id' => $warehouses->random()->id,
                'purchase_price' => 75.00,
                'selling_price' => 99.00,
                'quantity' => 80,
                'alert_threshold' => 15,
                'unit' => 'piece',
                'min_stock' => 15,
                'max_stock' => 150,
                'is_active' => true,
            ],
            // Low stock items (for testing alerts)
            [
                'name' => 'HP LaserJet Pro M404n',
                'sku' => 'PRINT-HP-M404-01',
                'barcode' => '1234567890129',
                'description' => 'HP LaserJet Pro M404n Imprimante Laser Monochrome',
                'category_id' => $categories->where('name', 'Périphériques')->first()->id,
                'supplier_id' => $suppliers->random()->id,
                'warehouse_id' => $warehouses->random()->id,
                'purchase_price' => 280.00,
                'selling_price' => 349.00,
                'quantity' => 3,
                'alert_threshold' => 5,
                'unit' => 'piece',
                'min_stock' => 3,
                'max_stock' => 25,
                'is_active' => true,
            ],
            [
                'name' => 'Ubiquiti UniFi AP AC Pro',
                'sku' => 'NET-UBIQ-UAP-AC',
                'barcode' => '1234567890130',
                'description' => 'Ubiquiti UniFi AP AC Pro Point d\'Accès WiFi',
                'category_id' => $categories->where('name', 'Réseaux')->first()->id,
                'supplier_id' => $suppliers->random()->id,
                'warehouse_id' => $warehouses->random()->id,
                'purchase_price' => 120.00,
                'selling_price' => 159.00,
                'quantity' => 4,
                'alert_threshold' => 5,
                'unit' => 'piece',
                'min_stock' => 5,
                'max_stock' => 30,
                'is_active' => true,
            ],
            // Audio/Video
            [
                'name' => 'Sony WH-1000XM5',
                'sku' => 'AUDIO-SONY-XM5-01',
                'barcode' => '1234567890131',
                'description' => 'Sony WH-1000XM5 Casque Anti-Bruit',
                'category_id' => $categories->where('name', 'Audio/Vidéo')->first()->id,
                'supplier_id' => $suppliers->random()->id,
                'warehouse_id' => $warehouses->random()->id,
                'purchase_price' => 280.00,
                'selling_price' => 379.00,
                'quantity' => 35,
                'alert_threshold' => 8,
                'unit' => 'piece',
                'min_stock' => 8,
                'max_stock' => 70,
                'is_active' => true,
            ],
            // More products for variety
            [
                'name' => 'Kingston Fury Beast 32GB',
                'sku' => 'MEM-KING-FB32-01',
                'barcode' => '1234567890132',
                'description' => 'Kingston Fury Beast DDR5 32GB (2x16GB) 5200MHz',
                'category_id' => $categories->where('name', 'Informatique')->first()->id,
                'supplier_id' => $suppliers->random()->id,
                'warehouse_id' => $warehouses->random()->id,
                'purchase_price' => 110.00,
                'selling_price' => 149.00,
                'quantity' => 60,
                'alert_threshold' => 15,
                'unit' => 'kit',
                'min_stock' => 15,
                'max_stock' => 120,
                'is_active' => true,
            ],
            [
                'name' => 'Asus ROG Strix RTX 4080',
                'sku' => 'GPU-ASUS-RTX4080',
                'barcode' => '1234567890133',
                'description' => 'Asus ROG Strix GeForce RTX 4080 OC 16GB',
                'category_id' => $categories->where('name', 'Informatique')->first()->id,
                'supplier_id' => $suppliers->random()->id,
                'warehouse_id' => $warehouses->random()->id,
                'purchase_price' => 1200.00,
                'selling_price' => 1599.00,
                'quantity' => 12,
                'alert_threshold' => 3,
                'unit' => 'piece',
                'min_stock' => 3,
                'max_stock' => 25,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
