<?php

namespace App\Observers;

use App\Events\DashboardDataChanged;

class DashboardDataObserver
{
    public function saved($model): void
    {
        DashboardDataChanged::dispatch();
    }

    public function deleted($model): void
    {
        DashboardDataChanged::dispatch();
    }

    public function restored($model): void
    {
        DashboardDataChanged::dispatch();
    }
}

