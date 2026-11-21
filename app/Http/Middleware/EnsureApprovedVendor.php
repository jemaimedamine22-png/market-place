<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApprovedVendor
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->vendorProfile || $user->vendorProfile->status !== 'approved') {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'ليس لديك صلاحية الوصول إلى خدمات البائع.',
                ], 403);
            }

            abort(403, 'ليس لديك صلاحية الوصول إلى لوحة البائع.');
        }

        return $next($request);
    }
}

