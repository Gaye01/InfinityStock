<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    /**
     * Display a listing of the stock movements.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->input('per_page', 15);
            $productId = $request->input('product_id');
            $type = $request->input('type');
            $warehouseId = $request->input('warehouse_id');
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');

            $query = StockMovement::query();

            if ($productId) {
                $query->where('product_id', $productId);
            }

            if ($type) {
                $query->where('type', $type);
            }

            if ($warehouseId) {
                $query->where('warehouse_id', $warehouseId);
            }

            if ($startDate && $endDate) {
                $query->dateRange($startDate, $endDate);
            }

            $movements = $query->with(['product', 'user', 'warehouse', 'supplier'])
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);

            return $this->paginatedResponse($movements, 'Stock movements retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve stock movements', $e->getMessage(), 500);
        }
    }

    /**
     * Store a newly created stock movement.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'product_id' => 'required|uuid|exists:products,id',
                'type' => 'required|in:IN,OUT,ADJUSTMENT',
                'quantity' => 'required|integer|min:1',
                'reference' => 'nullable|string|max:255',
                'description' => 'nullable|string',
                'warehouse_id' => 'nullable|uuid|exists:warehouses,id',
                'supplier_id' => 'nullable|uuid|exists:suppliers,id',
            ]);

            $product = Product::findOrFail($validated['product_id']);
            $user = Auth::user();

            // Check if sufficient stock for OUT movements
            if ($validated['type'] === 'OUT' && $product->quantity < $validated['quantity']) {
                return $this->errorResponse('Insufficient stock. Available: ' . $product->quantity, null, 400);
            }

            DB::beginTransaction();

            try {
                $quantityBefore = $product->quantity;

                // Calculate new quantity based on movement type
                switch ($validated['type']) {
                    case 'IN':
                        $quantityAfter = $product->quantity + $validated['quantity'];
                        break;
                    case 'OUT':
                        $quantityAfter = $product->quantity - $validated['quantity'];
                        break;
                    case 'ADJUSTMENT':
                        $quantityAfter = $validated['quantity']; // Direct set
                        break;
                    default:
                        $quantityAfter = $product->quantity;
                }

                // Create stock movement
                $movement = StockMovement::create([
                    'product_id' => $validated['product_id'],
                    'type' => $validated['type'],
                    'quantity' => $validated['quantity'],
                    'quantity_before' => $quantityBefore,
                    'quantity_after' => $quantityAfter,
                    'reference' => $validated['reference'] ?? null,
                    'description' => $validated['description'] ?? null,
                    'user_id' => $user->id,
                    'warehouse_id' => $validated['warehouse_id'] ?? $product->warehouse_id,
                    'supplier_id' => $validated['supplier_id'] ?? $product->supplier_id,
                ]);

                // Update product quantity
                $product->update(['quantity' => $quantityAfter]);

                DB::commit();

                return $this->successResponse(
                    $movement->load(['product', 'user', 'warehouse', 'supplier']),
                    'Stock movement created successfully',
                    201
                );
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create stock movement', $e->getMessage(), 500);
        }
    }

    /**
     * Display the specified stock movement.
     *
     * @param StockMovement $stockMovement
     * @return JsonResponse
     */
    public function show(StockMovement $stockMovement): JsonResponse
    {
        try {
            $stockMovement->load(['product', 'user', 'warehouse', 'supplier']);
            return $this->successResponse($stockMovement, 'Stock movement retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve stock movement', $e->getMessage(), 500);
        }
    }

    /**
     * Get stock movements for a specific product.
     *
     * @param Product $product
     * @param Request $request
     * @return JsonResponse
     */
    public function productMovements(Product $product, Request $request): JsonResponse
    {
        try {
            $perPage = $request->input('per_page', 15);
            $type = $request->input('type');

            $query = $product->stockMovements();

            if ($type) {
                $query->where('type', $type);
            }

            $movements = $query->with(['user', 'warehouse', 'supplier'])
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);

            return $this->paginatedResponse($movements, 'Product stock movements retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve stock movements', $e->getMessage(), 500);
        }
    }

    /**
     * Get stock movement statistics.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function statistics(Request $request): JsonResponse
    {
        try {
            $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
            $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));
            $warehouseId = $request->input('warehouse_id');

            $query = StockMovement::query()->dateRange($startDate, $endDate);

            if ($warehouseId) {
                $query->where('warehouse_id', $warehouseId);
            }

            $in = (clone $query)->where('type', 'IN')->sum('quantity');
            $out = (clone $query)->where('type', 'OUT')->sum('quantity');
            $adjustment = (clone $query)->where('type', 'ADJUSTMENT')->sum('quantity');

            $stats = [
                'total_in' => $in,
                'total_out' => $out,
                'total_adjustment' => $adjustment,
                'net_change' => $in - $out,
                'date_range' => [
                    'start' => $startDate,
                    'end' => $endDate,
                ],
            ];

            return $this->successResponse($stats, 'Statistics retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve statistics', $e->getMessage(), 500);
        }
    }

    /**
     * Get recent stock movements.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function recent(Request $request): JsonResponse
    {
        try {
            $limit = $request->input('limit', 10);

            $movements = StockMovement::with(['product', 'user'])
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get();

            return $this->successResponse($movements, 'Recent movements retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve recent movements', $e->getMessage(), 500);
        }
    }

    /**
     * Bulk stock movement (for inventory count).
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function bulkMovement(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'movements' => 'required|array|min:1',
                'movements.*.product_id' => 'required|uuid|exists:products,id',
                'movements.*.type' => 'required|in:IN,OUT,ADJUSTMENT',
                'movements.*.quantity' => 'required|integer',
                'movements.*.reference' => 'nullable|string',
                'movements.*.description' => 'nullable|string',
            ]);

            $user = Auth::user();
            $results = [];

            DB::beginTransaction();

            try {
                foreach ($validated['movements'] as $movementData) {
                    $product = Product::findOrFail($movementData['product_id']);
                    $quantityBefore = $product->quantity;

                    switch ($movementData['type']) {
                        case 'IN':
                            $quantityAfter = $product->quantity + $movementData['quantity'];
                            break;
                        case 'OUT':
                            if ($product->quantity < $movementData['quantity']) {
                                DB::rollBack();
                                return $this->errorResponse(
                                    "Insufficient stock for product: {$product->name}. Available: {$product->quantity}",
                                    null,
                                    400
                                );
                            }
                            $quantityAfter = $product->quantity - $movementData['quantity'];
                            break;
                        case 'ADJUSTMENT':
                            $quantityAfter = $movementData['quantity'];
                            break;
                        default:
                            $quantityAfter = $product->quantity;
                    }

                    $movement = StockMovement::create([
                        'product_id' => $movementData['product_id'],
                        'type' => $movementData['type'],
                        'quantity' => $movementData['quantity'],
                        'quantity_before' => $quantityBefore,
                        'quantity_after' => $quantityAfter,
                        'reference' => $movementData['reference'] ?? null,
                        'description' => $movementData['description'] ?? null,
                        'user_id' => $user->id,
                        'warehouse_id' => $product->warehouse_id,
                    ]);

                    $product->update(['quantity' => $quantityAfter]);

                    $results[] = $movement;
                }

                DB::commit();

                return $this->successResponse($results, 'Bulk movement completed successfully');
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to process bulk movement', $e->getMessage(), 500);
        }
    }
}
