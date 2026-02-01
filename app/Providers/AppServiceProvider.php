<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use App\Events\DashboardDataChanged;
use App\Listeners\InvalidateDashboardCache;
use App\Models\Bill;
use App\Models\Quotation;
use App\Models\SupportTicket;
use App\Observers\DashboardDataObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Fix for MySQL key length issue
        Schema::defaultStringLength(191);

        // Register dashboard cache invalidation listener
        Event::listen(DashboardDataChanged::class, [InvalidateDashboardCache::class, 'handle']);

        // Flush dashboard caches when key records change
        Bill::observe(DashboardDataObserver::class);
        Quotation::observe(DashboardDataObserver::class);
        SupportTicket::observe(DashboardDataObserver::class);
    }
}
