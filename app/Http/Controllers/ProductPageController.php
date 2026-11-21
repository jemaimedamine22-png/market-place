<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductPageController extends Controller
{
    /**
     * Display a single product page.
     */
    public function show(Product $product)
    {
        abort_unless(
            $product->status === 'approved',
            404
        );

        $product->load([
            'vendorProfile:id,store_name,slug',
            'category:id,name,slug',
            'primaryImage',
            'images' => function ($query) {
                $query->orderByDesc('is_primary')
                    ->orderBy('sort_order')
                    ->orderBy('id');
            },
        ]);

        return view('products.show', compact('product'));
    }
}
