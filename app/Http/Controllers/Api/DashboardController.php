<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    protected $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index(): JsonResponse
    {
        $summaryStats = $this->dashboardService->getSummaryStats();
        $lowStockProducts = $this->dashboardService->getLowStockProducts();
        $recentMovements = $this->dashboardService->getRecentMovements();
        $stockValueByCategory = $this->dashboardService->getStockValueByCategory();

        return response()->json([
            'summary_stats' => $summaryStats,
            'low_stock_products' => $lowStockProducts,
            'recent_movements' => $recentMovements,
            'stock_value_by_category' => $stockValueByCategory,
        ]);
    }
}
