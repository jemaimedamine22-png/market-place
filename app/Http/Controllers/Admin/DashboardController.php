<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\VendorProfile;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),

            'vendors' => VendorProfile::where('status', 'approved')->count(),

            'pending_vendors' => VendorProfile::where('status', 'pending')->count(),

            'products' => Product::count(),

            'approved_products' => Product::where('status', 'approved')->count(),

            'pending_products' => Product::where('status', 'pending')->count(),

            'rejected_products' => Product::where('status', 'rejected')->count(),

            'orders' => Order::count(),

            'pending_orders' => Order::where('status', 'pending')->count(),

            'confirmed_orders' => Order::where('status', 'confirmed')->count(),

            'cancelled_orders' => Order::where('status', 'cancelled')->count(),

            'categories' => Category::count(),
        ];

        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        $pendingProducts = Product::with([
            'vendorProfile',
            'category',
            'primaryImage',
        ])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        // جميع المستخدمين مع بيانات متاجرهم
        $users = User::with('vendorProfile')
            ->latest()
            ->paginate(10);

        return view('admin.dashboard', compact(
            'stats',
            'recentOrders',
            'pendingProducts',
            'users'
        ));
    }
}


