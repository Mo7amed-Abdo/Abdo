<?php

use App\Http\Controllers\Api\V1\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\V1\Admin\DashboardController;
use App\Http\Controllers\Api\V1\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Api\V1\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Api\V1\Admin\SupplierController;
use App\Http\Controllers\Api\V1\Admin\UserController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CartController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\MessageController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\ProductInteractionController;
use App\Http\Controllers\Api\V1\WishlistController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/products/featured', [ProductController::class, 'featured']);
    Route::get('/products/bestsellers', [ProductController::class, 'bestsellers']);
    Route::get('/products/check-tier', [ProductController::class, 'getApplicableTier']);
    Route::get('/products/{identifier}', [ProductController::class, 'show']);
    Route::get('/products/{productId}/reactions', [ProductInteractionController::class, 'getReactions']);
    Route::get('/products/{productId}/comments', [ProductInteractionController::class, 'getComments']);
    Route::get('/products/{productId}/stats', [ProductInteractionController::class, 'getProductStats']);
    Route::get('/products', [ProductController::class, 'index']);
    
    Route::get('/categories/{slug}', [CategoryController::class, 'show']);
    Route::get('/categories', [CategoryController::class, 'index']);

    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/user', [AuthController::class, 'user']);
        Route::put('/user/profile', [AuthController::class, 'updateProfile']);

        Route::get('/cart', [CartController::class, 'index']);
        Route::post('/cart/add', [CartController::class, 'add']);
        Route::put('/cart/{id}', [CartController::class, 'update']);
        Route::delete('/cart/{id}', [CartController::class, 'remove']);
        Route::delete('/cart', [CartController::class, 'clear']);

        Route::get('/orders', [OrderController::class, 'index']);
        Route::post('/orders', [OrderController::class, 'store']);
        Route::get('/orders/{id}', [OrderController::class, 'show']);

        Route::get('/notifications', [NotificationController::class, 'index']);
        Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
        Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
        Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);

        Route::get('/messages', [MessageController::class, 'index']);
        Route::get('/messages/conversation/{userId}', [MessageController::class, 'conversation']);
        Route::post('/messages/send', [MessageController::class, 'send']);
        Route::get('/messages/unread-count', [MessageController::class, 'unreadCount']);

        Route::get('/wishlists', [WishlistController::class, 'index']);
        Route::post('/wishlists/add', [WishlistController::class, 'add']);
        Route::delete('/wishlists/{productId}', [WishlistController::class, 'remove']);
        Route::get('/wishlists/check/{productId}', [WishlistController::class, 'check']);
        
        Route::post('/products/{productId}/reactions', [ProductInteractionController::class, 'toggleReaction']);
        Route::post('/products/{productId}/comments', [ProductInteractionController::class, 'addComment']);
        Route::delete('/products/{productId}/comments/{commentId}', [ProductInteractionController::class, 'deleteComment']);
    });

    Route::prefix('admin')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
        Route::get('/dashboard/stats', [DashboardController::class, 'stats']);

        Route::apiResource('/products', AdminProductController::class);
        Route::apiResource('/categories', AdminCategoryController::class);
        Route::apiResource('/suppliers', SupplierController::class);
        Route::apiResource('/orders', AdminOrderController::class);
        Route::patch('/orders/{id}/status', [AdminOrderController::class, 'updateStatus']);
        Route::patch('/orders/{id}/payment', [AdminOrderController::class, 'updatePaymentStatus']);
        Route::apiResource('/users', UserController::class);
    });
});
