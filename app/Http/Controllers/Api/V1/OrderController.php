<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $orders = Order::with(['items.product', 'items.pricingTier'])
            ->where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 10));

        return response()->json($orders);
    }

    public function show(int $id, Request $request): JsonResponse
    {
        $order = Order::with(['items.product', 'items.pricingTier'])
            ->where('user_id', $request->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        return response()->json($order);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
            'shipping_city' => 'required|string|max:100',
            'shipping_country' => 'required|string|max:100',
            'notes' => 'nullable|string|max:1000',
        ]);

        $cartItems = Cart::with(['product', 'pricingTier'])
            ->where('user_id', $request->user()->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['message' => 'Cart is empty'], 400);
        }

        return DB::transaction(function () use ($cartItems, $validated, $request) {
            // Use cart item's unit_price (which comes from the tier)
            $subtotal = $cartItems->sum(fn($item) => $item->getSubtotal());
            $shippingCost = 0;
            $tax = $subtotal * 0.1;
            $total = $subtotal + $shippingCost + $tax;

            $order = Order::create([
                'user_id' => $request->user()->id,
                'order_number' => Order::generateOrderNumber(),
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'tax' => $tax,
                'total' => $total,
                ...$validated,
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'price' => $item->unit_price,
                    'quantity' => $item->quantity,
                    'total' => $item->getSubtotal(),
                    'tier_label' => $item->pricingTier?->tier_label,
                    'price_type' => $item->price_type,
                ]);

                $item->product->decrement('stock', $item->quantity);
            }

            Cart::where('user_id', $request->user()->id)->delete();

            return response()->json([
                'message' => 'Order created successfully',
                'order' => $order->load(['items.product', 'items.pricingTier']),
            ], 201);
        });
    }
}
