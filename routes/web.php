<?php

use App\Http\Controllers\Auth\WebAuthController;
use App\Http\Controllers\ProductPageController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderPageController;

use App\Http\Controllers\Vendor\DashboardController;
use App\Http\Controllers\Vendor\ProductController;

use App\Http\Controllers\Admin\ProductModerationController;
use App\Http\Controllers\Admin\VendorManagementController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

use App\Models\Category;
use App\Models\Product;

use Illuminate\Support\Facades\Route;


// ======================================================
// Home Page
// ======================================================

Route::get('/', function () {

    $categories = Category::query()
        ->whereNull('parent_id')
        ->where('is_active', true)
        ->orderBy('name')
        ->get();

    $products = Product::query()
        ->where('status', 'approved')
        ->where('quantity', '>', 0)
        ->with([
            'primaryImage',
            'category',
        ])
        ->latest()
        ->take(8)
        ->get();

    return view('home.index', compact(
        'categories',
        'products'
    ));

})->name('home');


// ======================================================
// Guest Authentication Routes
// ======================================================

Route::middleware('guest')->group(function () {

    Route::get('/register', [WebAuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [WebAuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [WebAuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [WebAuthController::class, 'login'])
        ->name('login.store');

});


// ======================================================
// Authenticated Routes
// ======================================================

Route::middleware('auth')->group(function () {

    // Logout

    Route::post('/logout', [WebAuthController::class, 'logout'])
        ->name('logout');


    // Shopping Cart Routes

    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart/items', [CartController::class, 'store'])
        ->name('cart.store');

    Route::patch('/cart/items/{cartItem}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/cart/items/{cartItem}', [CartController::class, 'destroy'])
        ->name('cart.destroy');


    // Checkout Routes

    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');


    // Orders

    Route::get('/orders/{order}', [OrderPageController::class, 'show'])
        ->name('orders.show');

    Route::get('/orders', [OrderPageController::class, 'index'])
        ->name('orders.index');

    Route::post('/orders/{order}/cancel', [OrderPageController::class, 'cancel'])
        ->name('orders.cancel');


    // ==================================================
    // Approved Vendor Routes
    // ==================================================

    Route::middleware('vendor.approved')->group(function () {

        // Vendor Dashboard

        Route::get('/vendor/dashboard', [DashboardController::class, 'index'])
            ->name('vendor.dashboard');


        // Vendor Products

        Route::get('/vendor/products/create', [ProductController::class, 'create'])
            ->name('vendor.products.create');

        Route::post('/vendor/products', [ProductController::class, 'store'])
            ->name('vendor.products.store');

        Route::get('/vendor/products/{product}/edit', [ProductController::class, 'edit'])
            ->name('vendor.products.edit');

        Route::put('/vendor/products/{product}', [ProductController::class, 'update'])
            ->name('vendor.products.update');

        Route::delete('/vendor/products/{product}', [ProductController::class, 'destroy'])
            ->name('vendor.products.destroy');

    });

});


// ======================================================
// Admin Dashboard
// ======================================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [
            AdminDashboardController::class,
            'index',
        ])->name('dashboard');


        // Product Moderation

        Route::post('/products/{product}/approve', [
            ProductModerationController::class,
            'approve',
        ])->name('products.approve');

        Route::post('/products/{product}/reject', [
            ProductModerationController::class,
            'reject',
        ])->name('products.reject');


        // Vendor Management

        Route::post('/users/{user}/promote', [
            VendorManagementController::class,
            'promote',
        ])->name('users.promote');

        Route::post('/users/{user}/revoke-vendor', [
            VendorManagementController::class,
            'revoke',
        ])->name('users.revoke-vendor');

    });


// ======================================================
// Public Product Details
// ======================================================

Route::get('/products/{product:slug}', [
    ProductPageController::class,
    'show',
])->name('products.show');





