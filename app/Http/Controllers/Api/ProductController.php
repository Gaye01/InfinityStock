<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the products.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->input('per_page', 15);
            $search = $request->input('search');
            $categoryId = $request->input('category_id');
            $warehouseId = $request->input('warehouse_id');
            $supplierId = $request->input('supplier_id');
            $lowStock = $request->input('low_stock', false);
            $activeOnly = $request->input('active_only', true);

            $query = Product::query();

            if ($activeOnly) {
                $query->active();
            }

            if ($search) {
                $query->search($search);
            }

            if ($categoryId) {
                $query->where('category_id', $categoryId);
            }

            if ($warehouseId) {
                $query->where('warehouse_id', $warehouseId);
            }

            if ($supplierId) {
                $query->where('supplier_id', $supplierId);
            }

            if ($lowStock) {
                $query->lowStock();
            }

            $products = $query->with(['category', 'warehouse', 'supplier'])
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);

            return $this->paginatedResponse($products, 'Products retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve products', $e->getMessage(), 500);
        }
    }

    /**
     * Store a newly created product.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'sku' => 'required|string|unique:products,sku|max:100',
                'barcode' => 'nullable|string|unique:products,barcode|max:100',
                'description' => 'nullable|string',
                'category_id' => 'nullable|uuid|exists:categories,id',
                'supplier_id' => 'nullable|uuid|exists:suppliers,id',
                'warehouse_id' => 'nullable|uuid|exists:warehouses,id',
                'purchase_price' => 'required|numeric|min:0',
                'selling_price' => 'required|numeric|min:0',
                'quantity' => 'required|integer|min:0',
                'alert_threshold' => 'required|integer|min:0',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'unit' => 'nullable|string|max:50',
                'min_stock' => 'nullable|integer|min:0',
                'max_stock' => 'nullable|integer|min:0',
                'is_active' => 'sometimes|boolean',
            ]);

            // Handle image upload
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = Str::uuid() . '.' . $image->getClientOriginalExtension();
                $image->storeAs('products', $imageName, 'public');
                $validated['image'] = $imageName;
            }

            $product = Product::create($validated);

            return $this->successResponse($product->load(['category', 'warehouse', 'supplier']), 'Product created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create product', $e->getMessage(), 500);
        }
    }

    /**
     * Display the specified product.
     *
     * @param Product $product
     * @return JsonResponse
     */
    public function show(Product $product): JsonResponse
    {
        try {
            $product->load(['category', 'warehouse', 'supplier', 'stockMovements.user']);
            return $this->successResponse($product, 'Product retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve product', $e->getMessage(), 500);
        }
    }

    /**
     * Update the specified product.
     *
     * @param Request $request
     * @param Product $product
     * @return JsonResponse
     */
    public function update(Request $request, Product $product): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'sometimes|string|max:255',
                'sku' => 'sometimes|string|unique:products,sku,' . $product->id . '|max:100',
                'barcode' => 'nullable|string|unique:products,barcode,' . $product->id . '|max:100',
                'description' => 'nullable|string',
                'category_id' => 'nullable|uuid|exists:categories,id',
                'supplier_id' => 'nullable|uuid|exists:suppliers,id',
                'warehouse_id' => 'nullable|uuid|exists:warehouses,id',
                'purchase_price' => 'sometimes|numeric|min:0',
                'selling_price' => 'sometimes|numeric|min:0',
                'quantity' => 'sometimes|integer|min:0',
                'alert_threshold' => 'sometimes|integer|min:0',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'unit' => 'nullable|string|max:50',
                'min_stock' => 'nullable|integer|min:0',
                'max_stock' => 'nullable|integer|min:0',
                'is_active' => 'sometimes|boolean',
            ]);

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image
                if ($product->image) {
                    \Storage::disk('public')->delete('products/' . $product->image);
                }
                $image = $request->file('image');
                $imageName = Str::uuid() . '.' . $image->getClientOriginalExtension();
                $image->storeAs('products', $imageName, 'public');
                $validated['image'] = $imageName;
            }

            $product->update($validated);

            return $this->successResponse($product->load(['category', 'warehouse', 'supplier']), 'Product updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update product', $e->getMessage(), 500);
        }
    }

    /**
     * Remove the specified product.
     *
     * @param Product $product
     * @return JsonResponse
     */
    public function destroy(Product $product): JsonResponse
    {
        try {
            // Check if product has stock movements
            if ($product->stockMovements()->count() > 0) {
                return $this->errorResponse('Cannot delete product with stock history. Consider deactivating instead.', null, 400);
            }

            // Delete image
            if ($product->image) {
                \Storage::disk('public')->delete('products/' . $product->image);
            }

            $product->delete();

            return $this->successResponse(null, 'Product deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete product', $e->getMessage(), 500);
        }
    }

    /**
     * Get all active products (for dropdowns)
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function active(Request $request): JsonResponse
    {
        try {
            $query = Product::active();

            if ($request->warehouse_id) {
                $query->where('warehouse_id', $request->warehouse_id);
            }

            $products = $query->orderBy('name')->get(['id', 'name', 'sku', 'quantity', 'barcode']);
            return $this->successResponse($products, 'Active products retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve products', $e->getMessage(), 500);
        }
    }

    /**
     * Search products by SKU or barcode
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'query' => 'required|string|min:2',
            ]);

            $query = $request->input('query');

            $products = Product::active()
                ->where(function ($q) use ($query) {
                    $q->where('sku', 'ilike', "%{$query}%")
                        ->orWhere('barcode', 'ilike', "%{$query}%")
                        ->orWhere('name', 'ilike', "%{$query}%");
                })
                ->with(['category', 'warehouse'])
                ->limit(20)
                ->get();

            return $this->successResponse($products, 'Search results retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Search failed', $e->getMessage(), 500);
        }
    }

    /**
     * Get low stock products
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function lowStock(Request $request): JsonResponse
    {
        try {
            $perPage = $request->input('per_page', 15);

            $products = Product::active()
                ->lowStock()
                ->with(['category', 'warehouse', 'supplier'])
                ->orderBy('quantity', 'asc')
                ->paginate($perPage);

            return $this->paginatedResponse($products, 'Low stock products retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve products', $e->getMessage(), 500);
        }
    }

    /**
     * Generate unique SKU
     *
     * @return JsonResponse
     */
    public function generateSku(): JsonResponse
    {
        try {
            $prefix = 'PRD';
            $timestamp = now()->format('ymd');
            $random = strtoupper(Str::random(4));
            $sku = $prefix . $timestamp . $random;

            // Ensure SKU is unique
            while (Product::where('sku', $sku)->exists()) {
                $random = strtoupper(Str::random(4));
                $sku = $prefix . $timestamp . $random;
            }

            return $this->successResponse(['sku' => $sku], 'SKU generated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to generate SKU', $e->getMessage(), 500);
        }
    }
}
