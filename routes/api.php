<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiteContentController;

// Public product and category routes
Route::get('/products', [ProductController::class, 'index']);
Route::get('/product-filter-options', [ProductController::class, 'filterOptions']);
Route::get('/filter-options', [ProductController::class, 'filterOptions']);
Route::get('/products/{product}', [ProductController::class, 'show']);

// Site content & categories
Route::get('/site/content', [SiteContentController::class, 'index']);
Route::get('/categories', function () {
    return response()->json(\App\Models\Category::withCount('products')->get());
});
// Public brands for All Products sidebar
Route::get('/brands', function () {
    return response()->json(
        \App\Models\Brand::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'name', 'slug'])
    );
});

// Order placement allows both guest & authenticated users
Route::middleware('web')->group(function () {

    Route::post('/orders', [OrderController::class, 'store']);
    Route::post('/orders/lookup', [OrderController::class, 'lookup'])->middleware('throttle:30,1');

    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);

    Route::middleware('auth')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/me', [AuthController::class, 'me']);

        // Cart
        Route::get('/cart', [CartController::class, 'index']);
        Route::post('/cart', [CartController::class, 'store']);
        Route::patch('/cart/{cartItem}', [CartController::class, 'update']);
        Route::delete('/cart/{cartItem}', [CartController::class, 'destroy']);

        // Order history
        Route::get('/orders/{order}', [OrderController::class, 'show']);
        Route::get('/my-orders', [OrderController::class, 'mine']);

        // Profile
        Route::put('/profile', [AuthController::class, 'updateProfile']);
    });
});
Route::get('/sidebar-products', function () {
    $popular = \App\Models\Product::where('is_active', true)
        ->where('is_popular', true)
        ->latest('id')
        ->first();

    $newArrival = \App\Models\Product::where('is_active', true)
        ->where('is_new_arrival', true)
        ->latest('id')
        ->first();

    return response()->json([
        'popular' => $popular,
        'new_arrival' => $newArrival,
    ]);
});

