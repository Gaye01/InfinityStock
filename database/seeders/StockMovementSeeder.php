<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class StockMovementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::all();
        $users = User::all();
        $warehouses = Warehouse::all();
        $suppliers = Supplier::all();

        if ($products->isEmpty() || $users->isEmpty()) {
            $this->command->warn('Please run ProductSeeder and UserSeeder first.');
            return;
        }

        // Create stock movements for the past 30 days
        for ($i = 0; $i < 50; $i++) {
            $product = $products->random();
            $user = $users->random();
            $warehouse = $warehouses->random();
            $supplier = $suppliers->random();

            // Random movement type
            $types = ['IN', 'OUT', 'ADJUSTMENT'];
            $type = $types[array_rand($types)];

            // Random quantity
            $quantity = rand(1, 20);

            // Calculate quantity before and after
            $quantityBefore = $product->quantity;
            
            switch ($type) {
                case 'IN':
                    $quantityAfter = $quantityBefore + $quantity;
                    break;
                case 'OUT':
                    $quantityAfter = max(0, $quantityBefore - $quantity);
                    break;
                case 'ADJUSTMENT':
                    $quantityAfter = $quantity;
                    break;
                default:
                    $quantityAfter = $quantityBefore;
            }

            // Random date within the past 30 days
            $date = now()->subDays(rand(0, 30))->subHours(rand(0, 23));

            StockMovement::create([
                'product_id' => $product->id,
                'type' => $type,
                'quantity' => $quantity,
                'quantity_before' => $quantityBefore,
                'quantity_after' => $quantityAfter,
                'reference' => 'REF-' . strtoupper(uniqid()),
                'description' => $this->getDescription($type, $product->name),
                'user_id' => $user->id,
                'warehouse_id' => $warehouse->id,
                'supplier_id' => $type === 'IN' ? $supplier->id : null,
                'created_at' => $date,
                'updated_at' => $date,
            ]);

            // Update product quantity
            $product->update(['quantity' => $quantityAfter]);
        }
    }

    /**
     * Get description based on movement type
     */
    private function getDescription(string $type, string $productName): string
    {
        $descriptions = [
            'IN' => [
                "Achat de {$productName}",
                "Réception de stock {$productName}",
                "Approvisionnement {$productName}",
                "Livraison fournisseur pour {$productName}",
            ],
            'OUT' => [
                "Vente de {$productName}",
                "Sortie de stock {$productName}",
                "Utilisation interne {$productName}",
                "Distribution {$productName}",
            ],
            'ADJUSTMENT' => [
                "Ajustement d'inventaire {$productName}",
                "Correction de stock {$productName}",
                "Inventaire {$productName}",
            ],
        ];

        return $descriptions[$type][array_rand($descriptions[$type])];
    }
}
