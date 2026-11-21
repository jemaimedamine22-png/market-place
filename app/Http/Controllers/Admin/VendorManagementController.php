<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VendorManagementController extends Controller
{
    /**
     * Promote a regular user to an approved vendor.
     */
    public function promote(User $user)
    {
        if ($user->isAdmin()) {
            return back()->with(
                'error',
                'لا يمكن ترقية حساب المدير إلى بائع.'
            );
        }

        $vendorProfile = $user->vendorProfile;

        // Reactivate an existing vendor profile.
        if ($vendorProfile) {
            if ($vendorProfile->status === 'approved') {
                return back()->with(
                    'error',
                    'هذا المستخدم بائع معتمد بالفعل.'
                );
            }

            $vendorProfile->update([
                'status' => 'approved',
            ]);

            return back()->with(
                'success',
                'تمت إعادة تفعيل حساب البائع مع الاحتفاظ ببيانات متجره.'
            );
        }

        // Create a new vendor profile.
        DB::transaction(function () use ($user) {
            $baseSlug = Str::slug($user->name);

            if ($baseSlug === '') {
                $baseSlug = 'store';
            }

            $slug = $baseSlug;
            $counter = 1;

            while (
                DB::table('vendor_profiles')
                    ->where('slug', $slug)
                    ->exists()
            ) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            $user->vendorProfile()->create([
                'store_name' => $user->name,
                'slug' => $slug,
                'description' => null,
                'phone' => null,
                'status' => 'approved',
            ]);
        });

        return back()->with(
            'success',
            'تمت ترقية المستخدم إلى بائع بنجاح.'
        );
    }

    /**
     * Revoke vendor access without deleting store data.
     */
    public function revoke(User $user)
    {
        if ($user->isAdmin()) {
            return back()->with(
                'error',
                'لا يمكن إلغاء صلاحية البائع من حساب المدير.'
            );
        }

        $vendorProfile = $user->vendorProfile;

        if (!$vendorProfile) {
            return back()->with(
                'error',
                'هذا المستخدم ليس بائعاً.'
            );
        }

        if ($vendorProfile->status !== 'approved') {
            return back()->with(
                'error',
                'هذا البائع غير معتمد حالياً.'
            );
        }

        $vendorProfile->update([
            'status' => 'suspended',
        ]);

        return back()->with(
            'success',
            'تم إيقاف صلاحية البيع مع الاحتفاظ ببيانات المتجر والمنتجات والطلبات.'
        );
    }
}


