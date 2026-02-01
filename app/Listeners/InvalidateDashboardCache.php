<?php

namespace App\Listeners;

use App\Events\DashboardDataChanged;
use Illuminate\Support\Facades\Cache;

class InvalidateDashboardCache
{
    public function handle(DashboardDataChanged $event): void
    {
        // If cache store supports tags
        try {
            Cache::tags(['dashboard'])->flush();
        } catch (\Throwable $e) {
            // Fallback: cache store doesn't support tags; flush entire cache to avoid stale dashboard data
            Cache::flush();
        }
    }
}


