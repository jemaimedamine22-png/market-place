<?php

namespace App\Console\Commands;

use App\Models\InventoryReservation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpireInventoryReservations extends Command
{
    protected $signature = 'inventory:expire-reservations';

    protected $description = 'Expire inventory reservations that have passed their expiration time';

    public function handle(): int
    {
        $expiredCount = DB::transaction(function () {
            return InventoryReservation::query()
                ->where('status', 'reserved')
                ->where('expires_at', '<=', now())
                ->update([
                    'status' => 'expired',
                    'updated_at' => now(),
                ]);
        });

        $this->info("Expired {$expiredCount} inventory reservation(s).");

        return self::SUCCESS;
    }
}
