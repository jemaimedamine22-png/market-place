<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $vendorProfile = $user->vendorProfile;

        abort_unless($vendorProfile, 403);

        $products = $vendorProfile->products()
            ->with([
                'category',
                'primaryImage',
            ])
            ->latest()
            ->paginate(10);

        $stats = [
            'total' => $vendorProfile->products()->count(),

            'approved' => $vendorProfile->products()
                ->where('status', 'approved')
                ->count(),

            'pending' => $vendorProfile->products()
                ->where('status', 'pending')
                ->count(),

            'rejected' => $vendorProfile->products()
                ->where('status', 'rejected')
                ->count(),
        ];

        return view('vendor.dashboard', compact(
            'vendorProfile',
            'products',
            'stats'
        ));
    }
}
