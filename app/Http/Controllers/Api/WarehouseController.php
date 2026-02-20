<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    /**
     * Display a listing of the warehouses.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->input('per_page', 15);
            $search = $request->input('search');
            $activeOnly = $request->input('active_only', false);

            $query = Warehouse::query();

            if ($activeOnly) {
                $query->active();
            }

            if ($search) {
                $query->where('name', 'ilike', "%{$search}%")
                    ->orWhere('location', 'ilike', "%{$search}%")
                    ->orWhere('address', 'ilike', "%{$search}%");
            }

            $warehouses = $query->orderBy('created_at', 'desc')
                ->paginate($perPage);

            return $this->paginatedResponse($warehouses, 'Warehouses retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve warehouses', $e->getMessage(), 500);
        }
    }

    /**
     * Store a newly created warehouse.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:warehouses,name',
                'location' => 'nullable|string|max:255',
                'address' => 'nullable|string',
                'phone' => 'nullable|string|max:50',
                'email' => 'nullable|email',
                'is_active' => 'sometimes|boolean',
                'is_default' => 'sometimes|boolean',
            ]);

            // If this is the default warehouse, unset other defaults
            if ($request->input('is_default', false)) {
                Warehouse::where('is_default', true)->update(['is_default' => false]);
            }

            $warehouse = Warehouse::create($validated);

            return $this->successResponse($warehouse, 'Warehouse created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create warehouse', $e->getMessage(), 500);
        }
    }

    /**
     * Display the specified warehouse.
     *
     * @param Warehouse $warehouse
     * @return JsonResponse
     */
    public function show(Warehouse $warehouse): JsonResponse
    {
        try {
            $warehouse->load(['products', 'stockMovements']);
            return $this->successResponse($warehouse, 'Warehouse retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve warehouse', $e->getMessage(), 500);
        }
    }

    /**
     * Update the specified warehouse.
     *
     * @param Request $request
     * @param Warehouse $warehouse
     * @return JsonResponse
     */
    public function update(Request $request, Warehouse $warehouse): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'sometimes|string|max:255|unique:warehouses,name,' . $warehouse->id,
                'location' => 'nullable|string|max:255',
                'address' => 'nullable|string',
                'phone' => 'nullable|string|max:50',
                'email' => 'nullable|email',
                'is_active' => 'sometimes|boolean',
                'is_default' => 'sometimes|boolean',
            ]);

            // If setting as default, unset other defaults
            if ($request->input('is_default', false)) {
                Warehouse::where('is_default', true)->where('id', '!=', $warehouse->id)->update(['is_default' => false]);
            }

            $warehouse->update($validated);

            return $this->successResponse($warehouse, 'Warehouse updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update warehouse', $e->getMessage(), 500);
        }
    }

    /**
     * Remove the specified warehouse.
     *
     * @param Warehouse $warehouse
     * @return JsonResponse
     */
    public function destroy(Warehouse $warehouse): JsonResponse
    {
        try {
            // Check if warehouse has products
            if ($warehouse->products()->count() > 0) {
                return $this->errorResponse('Cannot delete warehouse with associated products', null, 400);
            }

            $warehouse->delete();

            return $this->successResponse(null, 'Warehouse deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete warehouse', $e->getMessage(), 500);
        }
    }

    /**
     * Get all active warehouses (for dropdowns)
     *
     * @return JsonResponse
     */
    public function active(): JsonResponse
    {
        try {
            $warehouses = Warehouse::active()->orderBy('name')->get();
            return $this->successResponse($warehouses, 'Active warehouses retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve warehouses', $e->getMessage(), 500);
        }
    }

    /**
     * Get the default warehouse
     *
     * @return JsonResponse
     */
    public function default(): JsonResponse
    {
        try {
            $warehouse = Warehouse::default()->first();
            
            if (!$warehouse) {
                return $this->errorResponse('No default warehouse found', null, 404);
            }

            return $this->successResponse($warehouse, 'Default warehouse retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve default warehouse', $e->getMessage(), 500);
        }
    }

    /**
     * Get warehouse statistics
     *
     * @param Warehouse $warehouse
     * @return JsonResponse
     */
    public function statistics(Warehouse $warehouse): JsonResponse
    {
        try {
            $stats = [
                'total_products' => $warehouse->products()->count(),
                'total_quantity' => $warehouse->products()->sum('quantity'),
                'total_value' => $warehouse->products()->sum(\DB::raw('quantity * purchase_price')),
                'low_stock_count' => $warehouse->products()->whereRaw('quantity <= alert_threshold')->count(),
            ];

            return $this->successResponse($stats, 'Warehouse statistics retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve statistics', $e->getMessage(), 500);
        }
    }
}
