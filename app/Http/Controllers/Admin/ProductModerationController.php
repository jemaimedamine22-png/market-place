<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RejectProductRequest;
use App\Models\Product;
use Illuminate\Support\Facades\Gate;

class ProductModerationController extends Controller
{
    /**
     * قبول منتج بعد مراجعته.
     */
    public function approve(Product $product)
    {
        Gate::authorize('approve', $product);

        if ($product->status !== 'pending') {
            return back()->with(
                'error',
                'هذا المنتج لم يعد بانتظار المراجعة.'
            );
        }

        $product->status = 'approved';
        $product->rejection_reason = null;
        $product->save();

        return back()->with(
            'success',
            'تمت الموافقة على المنتج بنجاح، وأصبح مؤهلاً للظهور في المتجر.'
        );
    }

    /**
     * رفض منتج مع تسجيل سبب الرفض.
     */
    public function reject(
        RejectProductRequest $request,
        Product $product
    ) {
        Gate::authorize('reject', $product);

        if ($product->status !== 'pending') {
            return back()->with(
                'error',
                'هذا المنتج لم يعد بانتظار المراجعة.'
            );
        }

        $product->status = 'rejected';
        $product->rejection_reason = $request->validated(
            'rejection_reason'
        );

        $product->save();

        return back()->with(
            'success',
            'تم رفض المنتج وتسجيل سبب الرفض.'
        );
    }
}

