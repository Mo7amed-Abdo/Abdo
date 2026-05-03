<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $cartItems = Cart::with(['product', 'pricingTier'])
            ->where('user_id', $request->user()->id)
            ->get();

        $total = $cartItems->sum(fn($item) => $item->getSubtotal());

        return response()->json([
            'items' => $cartItems,
            'total' => $total,
            'count' => $cartItems->count(),
        ]);
    }

    public function add(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'price_type' => 'sometimes|in:factory,supplier',
            'tier_id' => 'sometimes|exists:product_pricing_tiers,id',
        ]);

        $product = Product::with('pricingTiers')->findOrFail($validated['product_id']);
        $quantity = $validated['quantity'];
        $priceType = $validated['price_type'] ?? 'supplier';
        $tierId = $validated['tier_id'] ?? null;

        // If tier_id provided, validate it
        if ($tierId) {
            $tier = $product->allPricingTiers()->find($tierId);
            
            if (!$tier) {
                return response()->json(['message' => 'Invalid pricing tier'], 400);
            }

            // Check MOQ
            if ($quantity < $tier->moq) {
                return response()->json([
                    'message' => "Minimum order quantity is {$tier->moq} units",
                    'moq' => $tier->moq,
                ], 400);
            }

            // Check max qty
            if ($tier->max_qty !== null && $quantity > $tier->max_qty) {
                return response()->json([
                    'message' => "Maximum quantity for this tier is {$tier->max_qty} units",
                    'max_qty' => $tier->max_qty,
                ], 400);
            }

            $unitPrice = $tier->getPriceForType($priceType);
        } else {
            // Auto-select tier based on quantity
            $tier = $product->getApplicableTier($quantity);
            
            if (!$tier) {
                $lowestTier = $product->getLowestTier();
                return response()->json([
                    'message' => "Minimum order quantity is {$lowestTier->moq} units",
                    'moq' => $lowestTier->moq,
                ], 400);
            }

            $tierId = $tier->id;
            $unitPrice = $tier->getPriceForType($priceType);
        }

        // Check if item already in cart (with same tier)
        $existingItem = Cart::where('user_id', $request->user()->id)
            ->where('product_id', $validated['product_id'])
            ->where('pricing_tier_id', $tierId)
            ->where('price_type', $priceType)
            ->first();

        if ($existingItem) {
            $existingItem->update([
                'quantity' => $existingItem->quantity + $quantity,
                'unit_price' => $unitPrice,
            ]);
        } else {
            Cart::create([
                'user_id' => $request->user()->id,
                'product_id' => $validated['product_id'],
                'quantity' => $quantity,
                'pricing_tier_id' => $tierId,
                'unit_price' => $unitPrice,
                'price_type' => $priceType,
            ]);
        }

        return response()->json([
            'message' => 'Item added to cart',
            'tier' => $tier ?? null,
            'unit_price' => $unitPrice,
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:0',
            'price_type' => 'sometimes|in:factory,supplier',
        ]);

        $cartItem = Cart::with(['product.pricingTiers'])
            ->where('user_id', $request->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        if ($validated['quantity'] === 0) {
            $cartItem->delete();
            return response()->json(['message' => 'Item removed from cart']);
        }

        $quantity = $validated['quantity'];
        $priceType = $validated['price_type'] ?? $cartItem->price_type;

        // Re-validate tier for new quantity
        if ($cartItem->pricingTier) {
            $tier = $cartItem->product->allPricingTiers()->find($cartItem->pricing_tier_id);
            
            if ($quantity < $tier->moq) {
                return response()->json([
                    'message' => "Minimum order quantity is {$tier->moq} units",
                    'moq' => $tier->moq,
                ], 400);
            }

            if ($tier->max_qty !== null && $quantity > $tier->max_qty) {
                return response()->json([
                    'message' => "Maximum quantity for this tier is {$tier->max_qty} units",
                    'max_qty' => $tier->max_qty,
                ], 400);
            }

            $unitPrice = $tier->getPriceForType($priceType);
        } else {
            $tier = $cartItem->product->getApplicableTier($quantity);
            if (!$tier) {
                $lowestTier = $cartItem->product->getLowestTier();
                return response()->json([
                    'message' => "Minimum order quantity is {$lowestTier->moq} units",
                ], 400);
            }
            $cartItem->pricing_tier_id = $tier->id;
            $unitPrice = $tier->getPriceForType($priceType);
        }

        $cartItem->update([
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'price_type' => $priceType,
        ]);

        return response()->json([
            'message' => 'Cart updated',
            'unit_price' => $unitPrice,
        ]);
    }

    public function remove(int $id, Request $request): JsonResponse
    {
        Cart::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->delete();

        return response()->json(['message' => 'Item removed from cart']);
    }

    public function clear(Request $request): JsonResponse
    {
        Cart::where('user_id', $request->user()->id)->delete();

        return response()->json(['message' => 'Cart cleared']);
    }
}
