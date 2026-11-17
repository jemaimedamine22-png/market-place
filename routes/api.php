<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;

// Public Authentication Routes
Route::prefix('auth')->group(function () {

    Route::post('/register', [
        AuthController::class,
        'register'
    ])->middleware('throttle:5,1');

    Route::post('/login', [
        AuthController::class,
        'login'
    ])->middleware('throttle:5,1');

});

// Protected Routes
Route::middleware('auth:api')->group(function () {

    Route::get('/me', [
        AuthController::class,
        'me'
    ]);

    Route::post('/auth/logout', [
        AuthController::class,
        'logout'
    ]);

});

// Public product routes
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product}', [ProductController::class, 'show']);

// Protected product routes
Route::middleware('auth:api')->group(function () {

    Route::post('/products', [ProductController::class, 'store']);

    Route::put('/products/{product}', [ProductController::class, 'update']);
    Route::patch('/products/{product}', [ProductController::class, 'update']);

    Route::delete('/products/{product}', [ProductController::class, 'destroy']);

});
