<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProductImageController;
use App\Http\Controllers\Api\Admin\ProductApprovalController;
use App\Http\Controllers\Api\Vendor\VendorProductController;
use App\Http\Controllers\Api\Vendor\VendorProfileController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\VendorOrderController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\StoreController;

// Public Authentication Routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');
});

// Public Product Routes
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product}', [ProductController::class, 'show']);
// Public Category Routes
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}', [CategoryController::class, 'show']);
// Public Store Routes
Route::get('/stores', [StoreController::class, 'index']);
Route::get('/stores/{slug}', [StoreController::class, 'show']);

// Protected Routes
Route::middleware('auth:api')->group(function () {

    // Authentication
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Buyer Order Management
    Route::get('/orders', [OrderController::class, 'index']);

    Route::post('/orders', [OrderController::class, 'store']);

    Route::get('/orders/{order}', [OrderController::class, 'show']);
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel']);

    // Product Management
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{product}', [ProductController::class, 'update']);
    Route::patch('/products/{product}', [ProductController::class, 'update']);
    Route::delete('/products/{product}', [ProductController::class, 'destroy']);

    // Product Images Management
    Route::post('/products/{product}/images', [ProductImageController::class, 'store']);

    Route::patch(
        '/products/{product}/images/{image}/primary',
        [ProductImageController::class, 'setPrimary']
    );

    Route::delete(
        '/products/{product}/images/{image}',
        [ProductImageController::class, 'destroy']
    );

    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/products/pending',[ProductApprovalController::class, 'pending']);
        Route::patch('/products/{product}/reject', [ProductApprovalController::class, 'reject']);
        Route::patch('/products/{product}/approve', [ProductApprovalController::class, 'approve']);
    });
    Route::prefix('vendor')->group(function () {
        Route::get('/profile', [VendorProfileController::class, 'show']);
        Route::patch('/profile', [VendorProfileController::class, 'update']);


        Route::get('/products', [VendorProductController::class, 'index']);
        Route::get('/products/{product}', [VendorProductController::class, 'show']);
        
        Route::patch('/products/{product}/resubmit', [VendorProductController::class, 'resubmit']);
        
    });
    // Vendor Order Management
    Route::get('/vendor/orders', [VendorOrderController::class, 'index']);
    Route::get('/vendor/orders/{vendorOrder}', [VendorOrderController::class, 'show']);
    Route::post('/vendor/orders/{vendorOrder}/cancel',[VendorOrderController::class, 'cancel']);
    Route::post('/vendor/orders/{vendorOrder}/confirm',[VendorOrderController::class, 'confirm']);
    
});

// ======================================================
// Prometheus Metrics
// ======================================================

Route::get('/metrics', function (\App\Services\PrometheusMetrics $metrics) {
    return response(
        $metrics->render(),
        200,
        [
            'Content-Type' => 'text/plain; version=0.0.4; charset=utf-8',
        ]
    );
});
