<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Product::with(['category', 'supplier', 'pricingTiers'])->where('is_active', true);

        if ($request->has('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        if ($request->has('supplier')) {
            $query->whereHas('supplier', fn($q) => $q->where('id', $request->supplier));
        }

        if ($request->has('price_type')) {
            $query->where('price_type', $request->price_type);
        }

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');
        $query->orderBy($sort, $direction);

        $products = $query->paginate($request->get('per_page', 15));

        return response()->json($products);
    }

    public function featured(): JsonResponse
    {
        $products = Product::with(['category', 'supplier', 'pricingTiers'])
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json($products);
    }

    public function bestsellers(): JsonResponse
    {
        $products = Product::with(['category', 'supplier', 'pricingTiers'])
            ->where('is_active', true)
            ->where('is_bestseller', true)
            ->orderBy('view_count', 'desc')
            ->limit(10)
            ->get();

        return response()->json($products);
    }

    public function show(string $identifier): JsonResponse
    {
        $product = Product::with(['category', 'supplier', 'allPricingTiers'])
            ->where('is_active', true)
            ->when(is_numeric($identifier), fn($q) => $q->where('id', $identifier), fn($q) => $q->where('slug', $identifier))
            ->firstOrFail();

        $product->incrementViews();

        return response()->json($product);
    }

    public function getApplicableTier(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::with('pricingTiers')->findOrFail($request->product_id);
        $quantity = $request->quantity;

        $tier = $product->getApplicableTier($quantity);

        if (!$tier) {
            $lowestTier = $product->getLowestTier();
            
            if ($lowestTier && $quantity < $lowestTier->moq) {
                return response()->json([
                    'error' => true,
                    'message' => "Minimum order quantity is {$lowestTier->moq} units for this tier",
                    'moq' => $lowestTier->moq,
                ], 400);
            }

            return response()->json([
                'error' => true,
                'message' => 'Quantity exceeds all available tiers',
            ], 400);
        }

        return response()->json([
            'tier' => $tier,
            'total_price' => $quantity * $tier->factory_price_usd,
        ]);
    }
}
