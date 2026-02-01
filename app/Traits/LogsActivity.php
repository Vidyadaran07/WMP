<?php

namespace App\Traits;

use App\Services\ActivityLogService;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;

trait LogsActivity
{
    /**
     * Boot the trait
     */
    protected static function bootLogsActivity()
    {
        // Log creation
        static::created(function ($model) {
            try {
                if (method_exists($model, 'shouldLogActivity') && !$model->shouldLogActivity('created')) {
                    return;
                }
                App::make(ActivityLogService::class)->logCreated($model);
            } catch (\Exception $e) {
                // Activity logging failed, but don't block model creation
                Log::warning('Failed to log activity for ' . get_class($model) . ': ' . $e->getMessage());
            }
        });

        // Log updates
        static::updated(function ($model) {
            try {
                if (method_exists($model, 'shouldLogActivity') && !$model->shouldLogActivity('updated')) {
                    return;
                }
                $oldAttributes = $model->getOriginal();
                App::make(ActivityLogService::class)->logUpdated($model, $oldAttributes);
            } catch (\Exception $e) {
                // Activity logging failed, but don't block model update
                Log::warning('Failed to log activity for ' . get_class($model) . ': ' . $e->getMessage());
            }
        });

        // Log deletion
        static::deleted(function ($model) {
            try {
                if (method_exists($model, 'shouldLogActivity') && !$model->shouldLogActivity('deleted')) {
                    return;
                }
                App::make(ActivityLogService::class)->logDeleted($model);
            } catch (\Exception $e) {
                // Activity logging failed, but don't block model deletion
                Log::warning('Failed to log activity for ' . get_class($model) . ': ' . $e->getMessage());
            }
        });
    }

    /**
     * Override this method in your model to control logging behavior
     */
    public function shouldLogActivity(string $type): bool
    {
        return true;
    }
}

