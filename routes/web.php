
<?php

use App\Http\Controllers\Auth\WebAuthController;
use App\Http\Controllers\ProductPageController;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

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

// Guest Authentication Routes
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

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [WebAuthController::class, 'logout'])
        ->name('logout');
});

// Product Details
Route::get('/products/{product:slug}', [
    ProductPageController::class,
    'show',
])->name('products.show');
