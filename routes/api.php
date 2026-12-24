<?php

use App\Http\Controllers\Api\MarketplaceController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::post('/register', [MarketplaceController::class, 'register'])->middleware('throttle:6,1');
    Route::post('/login', [MarketplaceController::class, 'login'])->middleware('throttle:6,1');
    Route::get('/products', [MarketplaceController::class, 'products']);
    Route::get('/products/{product}', [MarketplaceController::class, 'product']);

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('/logout', [MarketplaceController::class, 'logout']);
        Route::post('/seller/products', [MarketplaceController::class, 'createProduct']);
        Route::put('/seller/products/{product}', [MarketplaceController::class, 'updateProduct']);
        Route::delete('/seller/products/{product}', [MarketplaceController::class, 'deleteProduct']);
        Route::get('/cart', [MarketplaceController::class, 'cart']);
        Route::post('/cart/{product}', [MarketplaceController::class, 'addCartItem']);
        Route::patch('/cart/items/{item}', [MarketplaceController::class, 'updateCartItem']);
        Route::delete('/cart/items/{item}', [MarketplaceController::class, 'deleteCartItem']);
        Route::post('/checkout', [MarketplaceController::class, 'checkout']);
        Route::get('/orders', [MarketplaceController::class, 'orders']);
        Route::get('/orders/{order}', [MarketplaceController::class, 'order']);
        Route::get('/seller/orders', [MarketplaceController::class, 'sellerOrders']);
        Route::patch('/seller/orders/{item}', [MarketplaceController::class, 'updateSellerOrder']);
    });
});
