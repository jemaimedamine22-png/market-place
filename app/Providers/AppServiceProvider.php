<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;
use Carbon\CarbonInterval;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Personal Access Tokens expire after 30 days
        Passport::personalAccessTokensExpireIn(
            CarbonInterval::days(30)
        );

        // Define OAuth Scopes
        Passport::tokensCan([
            'profile:read' => 'Read user profile',
            'products:read' => 'Read marketplace products',
            'orders:read' => 'Read user orders',
            'orders:create' => 'Create marketplace orders',
        ]);
    }
}
