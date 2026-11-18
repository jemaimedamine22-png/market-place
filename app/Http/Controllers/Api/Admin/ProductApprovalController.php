<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductApprovalController extends Controller
{
    /**
     * Display products waiting for admin approval.
     */
    public function pending(Request $request)
    {
        $products = Product::with([
            'vendorProfile:id,store_name,slug',
            'category:id,name,slug',
            'primaryImage:id,product_id,image_path,is_primary,sort_order',
        ])
            ->where('status', 'pending')
            ->latest()
            ->paginate(12);

        return ProductResource::collection($products);
    }
}

