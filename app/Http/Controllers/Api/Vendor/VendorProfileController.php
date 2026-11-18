<?php

namespace App\Http\Controllers\Api\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateVendorProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\VendorProfile;

class VendorProfileController extends Controller
{
    /**
     * Display the authenticated vendor's store profile.
     */
    public function show(Request $request)
    {
        $vendorProfile = $request->user()->vendorProfile;

        if (!$vendorProfile) {
            return response()->json([
                'message' => 'You do not have a vendor profile.',
            ], 403);
        }

        return response()->json([
            'data' => [
                'id' => $vendorProfile->id,
                'user_id' => $vendorProfile->user_id,
                'store_name' => $vendorProfile->store_name,
                'slug' => $vendorProfile->slug,
                'description' => $vendorProfile->description,
                'phone' => $vendorProfile->phone,
                'status' => $vendorProfile->status,
                'created_at' => $vendorProfile->created_at,
            ],
        ]);
    }

    /**
     * Update the authenticated vendor's store profile.
     */
    public function update(
        UpdateVendorProfileRequest $request
    ) {
        $vendorProfile = $request->user()->vendorProfile;

        if (!$vendorProfile) {
            return response()->json([
                'message' => 'You do not have a vendor profile.',
            ], 403);
        }

        $data = $request->validated();

        DB::transaction(function () use ($vendorProfile, $data) {

            if (
                isset($data['store_name']) &&
                $data['store_name'] !== $vendorProfile->store_name
            ) {
                $baseSlug = Str::slug($data['store_name']);
                $slug = $baseSlug;
                $counter = 1;

                while (
                    VendorProfile::where('slug', $slug)
                        ->where('id', '!=', $vendorProfile->id)
                        ->exists()
                ) {
                    $slug = $baseSlug . '-' . $counter;
                    $counter++;
                }

                $data['slug'] = $slug;
            }

            $vendorProfile->update($data);
        });

        $vendorProfile->refresh();

        return response()->json([
            'message' => 'Store profile updated successfully.',
            'data' => [
                'id' => $vendorProfile->id,
                'user_id' => $vendorProfile->user_id,
                'store_name' => $vendorProfile->store_name,
                'slug' => $vendorProfile->slug,
                'description' => $vendorProfile->description,
                'phone' => $vendorProfile->phone,
                'status' => $vendorProfile->status,
                'created_at' => $vendorProfile->created_at,
            ],
        ]);
    }
}