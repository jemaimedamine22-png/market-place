<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VendorOrder;

class VendorOrderPolicy
{
    /**
     * Determine whether the user can view vendor orders.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->vendorProfile()->exists();
    }

    /**
     * Determine whether the user can view the vendor order.
     */
    public function view(User $user, VendorOrder $vendorOrder): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->vendorProfile?->id === $vendorOrder->vendor_profile_id;
    }

    /**
     * Determine whether the user can confirm the vendor order.
     */
    public function confirm(User $user, VendorOrder $vendorOrder): bool
    {
        if ($user->isAdmin()) {
            return false;
        }

        return $user->vendorProfile?->id === $vendorOrder->vendor_profile_id;
    }

    /**
     * Determine whether the user can cancel the vendor order.
     */
    public function cancel(User $user, VendorOrder $vendorOrder): bool
    {
        if ($user->isAdmin()) {
            return false;
        }

        return $user->vendorProfile?->id === $vendorOrder->vendor_profile_id;
    }
}
