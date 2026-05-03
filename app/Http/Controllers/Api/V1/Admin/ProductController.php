<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductPricingTier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Product::with(['category', 'supplier', 'allPricingTiers']);

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->has('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $products = $query->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json($products);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'factory_price' => 'nullable|numeric|min:0',
            'supplier_price' => 'nullable|numeric|min:0',
            'moq' => 'nullable|integer|min:1',
            'stock' => 'required|integer|min:0',
            'sku' => 'required|string|unique:products,sku',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'image' => 'nullable|string',
            'images' => 'nullable|array',
            'price_type' => 'in:both,factory,supplier',
            'is_featured' => 'boolean',
            'is_bestseller' => 'boolean',
            'pricing_tiers' => 'nullable|array',
            'pricing_tiers.*.tier_label' => 'required|string|max:255',
            'pricing_tiers.*.min_qty' => 'required|integer|min:1',
            'pricing_tiers.*.max_qty' => 'nullable|integer|min:1',
            'pricing_tiers.*.factory_price_usd' => 'nullable|numeric|min:0',
            'pricing_tiers.*.supplier_price_usd' => 'nullable|numeric|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_featured'] = $validated['is_featured'] ?? false;
        $validated['is_bestseller'] = $validated['is_bestseller'] ?? false;
        $validated['moq'] = $validated['moq'] ?? 1;

        $pricingTiers = $validated['pricing_tiers'] ?? null;
        unset($validated['pricing_tiers']);

        $product = Product::create($validated);

        if ($pricingTiers) {
            foreach ($pricingTiers as $index => $tier) {
                ProductPricingTier::create([
                    'product_id' => $product->id,
                    'tier_label' => $tier['tier_label'],
                    'min_qty' => $tier['min_qty'],
                    'max_qty' => $tier['max_qty'] ?? null,
                    'moq' => $tier['min_qty'],
                    'factory_price_usd' => $tier['factory_price_usd'] ?? null,
                    'supplier_price_usd' => $tier['supplier_price_usd'] ?? null,
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]);
            }
        }

        return response()->json([
            'message' => 'Product created',
            'product' => $product->load(['category', 'supplier', 'allPricingTiers']),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $product = Product::with(['category', 'supplier', 'allPricingTiers'])->findOrFail($id);
        return response()->json($product);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|numeric|min:0',
            'factory_price' => 'nullable|numeric|min:0',
            'supplier_price' => 'nullable|numeric|min:0',
            'stock' => 'sometimes|integer|min:0',
            'sku' => 'sometimes|string|unique:products,sku,' . $id,
            'category_id' => 'sometimes|exists:categories,id',
            'supplier_id' => 'sometimes|exists:suppliers,id',
            'image' => 'nullable|string',
            'images' => 'nullable|array',
            'price_type' => 'in:both,factory,supplier',
            'is_featured' => 'boolean',
            'is_bestseller' => 'boolean',
            'is_active' => 'boolean',
        ]);

        if (isset($validated['name'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $product->update($validated);

        return response()->json([
            'message' => 'Product updated',
            'product' => $product->load(['category', 'supplier', 'allPricingTiers']),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        Product::findOrFail($id)->delete();
        return response()->json(['message' => 'Product deleted']);
    }
}
