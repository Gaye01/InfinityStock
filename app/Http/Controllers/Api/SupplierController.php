<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Display a listing of the suppliers.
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

            $query = Supplier::query();

            if ($activeOnly) {
                $query->active();
            }

            if ($search) {
                $query->where('name', 'ilike', "%{$search}%")
                    ->orWhere('code', 'ilike', "%{$search}%")
                    ->orWhere('email', 'ilike', "%{$search}%");
            }

            $suppliers = $query->orderBy('created_at', 'desc')
                ->paginate($perPage);

            return $this->paginatedResponse($suppliers, 'Suppliers retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve suppliers', $e->getMessage(), 500);
        }
    }

    /**
     * Store a newly created supplier.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'nullable|string|max:50|unique:suppliers,code',
                'email' => 'nullable|email',
                'phone' => 'nullable|string|max:50',
                'address' => 'nullable|string',
                'contact_person' => 'nullable|string|max:255',
                'is_active' => 'sometimes|boolean',
            ]);

            $supplier = Supplier::create($validated);

            return $this->successResponse($supplier, 'Supplier created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create supplier', $e->getMessage(), 500);
        }
    }

    /**
     * Display the specified supplier.
     *
     * @param Supplier $supplier
     * @return JsonResponse
     */
    public function show(Supplier $supplier): JsonResponse
    {
        try {
            $supplier->load(['products', 'stockMovements']);
            return $this->successResponse($supplier, 'Supplier retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve supplier', $e->getMessage(), 500);
        }
    }

    /**
     * Update the specified supplier.
     *
     * @param Request $request
     * @param Supplier $supplier
     * @return JsonResponse
     */
    public function update(Request $request, Supplier $supplier): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'sometimes|string|max:255',
                'code' => 'nullable|string|max:50|unique:suppliers,code,' . $supplier->id,
                'email' => 'nullable|email',
                'phone' => 'nullable|string|max:50',
                'address' => 'nullable|string',
                'contact_person' => 'nullable|string|max:255',
                'is_active' => 'sometimes|boolean',
            ]);

            $supplier->update($validated);

            return $this->successResponse($supplier, 'Supplier updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update supplier', $e->getMessage(), 500);
        }
    }

    /**
     * Remove the specified supplier.
     *
     * @param Supplier $supplier
     * @return JsonResponse
     */
    public function destroy(Supplier $supplier): JsonResponse
    {
        try {
            // Check if supplier has products
            if ($supplier->products()->count() > 0) {
                return $this->errorResponse('Cannot delete supplier with associated products', null, 400);
            }

            $supplier->delete();

            return $this->successResponse(null, 'Supplier deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete supplier', $e->getMessage(), 500);
        }
    }

    /**
     * Get all active suppliers (for dropdowns)
     *
     * @return JsonResponse
     */
    public function active(): JsonResponse
    {
        try {
            $suppliers = Supplier::active()->orderBy('name')->get();
            return $this->successResponse($suppliers, 'Active suppliers retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve suppliers', $e->getMessage(), 500);
        }
    }

    /**
     * Get supplier statistics
     *
     * @param Supplier $supplier
     * @return JsonResponse
     */
    public function statistics(Supplier $supplier): JsonResponse
    {
        try {
            $stats = [
                'total_products' => $supplier->products()->count(),
                'total_quantity' => $supplier->products()->sum('quantity'),
                'total_value' => $supplier->products()->sum(\DB::raw('quantity * purchase_price')),
            ];

            return $this->successResponse($stats, 'Supplier statistics retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve statistics', $e->getMessage(), 500);
        }
    }
}
