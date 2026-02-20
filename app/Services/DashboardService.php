<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getSummaryStats(): array
    {
        return [
            'total_products' => Product::count(),
            'total_stock_quantity' => Product::sum('quantity'),
            'total_stock_value' => Product::sum(DB::raw('quantity * purchase_price')),
            'low_stock_alerts' => Product::whereColumn('quantity', '<=', 'alert_threshold')->count(),
            'total_suppliers' => Supplier::where('is_active', true)->count(),
            'total_warehouses' => Warehouse::where('is_active', true)->count(),
        ];
    }

    public function getLowStockProducts(int $limit = 5)
    {
        return Product::whereColumn('quantity', '<=', 'alert_threshold')
            ->with('category')
            ->orderBy('quantity', 'asc')
            ->limit($limit)
            ->get();
    }

    public function getRecentMovements(int $limit = 5)
    {
        return StockMovement::with(['product', 'user', 'warehouse'])
            ->latest()
            -
            ->limit($limit)
            ->get();
    }

    public function getStockValueByCategory()
    {
        $categories = Category::all();
        $data = [];

        foreach ($categories as $category) {
            $value = Product::where('category_id', $category->id)
                ->sum(DB::raw('quantity * purchase_price'));

            if ($value > 0) {
                $data[] = [
                    'name' => $category->name,
                    'value' => (float) $value
                ];
            }
        }

        return $data;
    }
}