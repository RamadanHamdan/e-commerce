<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\InventoryController; // Untuk manajemen inventori di admin

// Public Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product}', [ProductController::class, 'show']);
Route::get('/categories', [CategoryController::class, 'index']);

// Protected Routes (Requires Authentication with Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Cart Routes
    Route::get('/cart', [CartController::class, 'show']);
    Route::post('/cart/add', [CartController::class, 'add']);
    Route::put('/cart/update/{cartItem}', [CartController::class, 'update']);
    Route::delete('/cart/remove/{cartItem}', [CartController::class, 'remove']);
    Route::post('/cart/checkout', [CartController::class, 'checkout']);

    // Order Routes
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);

    // Admin/Inventory Routes (Contoh: Hanya admin yang bisa mengakses)
    Route::middleware('can:manage-products')->group(function () { // Anda bisa membuat Gate/Policy untuk ini
        Route::apiResource('categories', CategoryController::class)->except(['index', 'show']);
        Route::apiResource('products', ProductController::class)->except(['index', 'show']);
        Route::post('/products/{product}/variants', [ProductController::class, 'addVariant']);
        Route::put('/product-variants/{productVariant}', [InventoryController::class, 'updateStock']); // Untuk penambahan/pengurangan stok
        Route::post('/product-variants/{productVariant}/adjust', [InventoryController::class, 'adjustStock']); // Untuk penambahan/pengurangan stok
        Route::put('/orders/{order}/status', [OrderController::class, 'updateStatus']); // Update status order oleh admin
    });
});