<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function stats(): JsonResponse
    {
        return response()->json([
            'total_products' => \App\Models\Product::count(),
            'total_orders' => \App\Models\Order::count(),
            'total_users' => \App\Models\User::where('role', 'customer')->count(),
            'total_suppliers' => \App\Models\Supplier::count(),
            'pending_orders' => \App\Models\Order::where('status', 'pending')->count(),
            'recent_orders' => \App\Models\Order::with('user')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get(),
            'low_stock_products' => \App\Models\Product::where('stock', '<', 10)
                ->orderBy('stock', 'asc')
                ->limit(5)
                ->get(),
        ]);
    }
}
