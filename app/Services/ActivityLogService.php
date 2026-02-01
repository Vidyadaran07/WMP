<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogService
{
    /**
     * Log an activity
     */
    public function log(
        string $type,
        string $description,
        ?Model $subject = null,
        ?array $properties = null,
        ?int $userId = null
    ): ActivityLog {
        return ActivityLog::create([
            'user_id' => $userId ?? Auth::id(),
            'type' => $type,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id' => $subject?->id,
            'description' => $description,
            'properties' => $properties,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Log model creation
     */
    public function logCreated(Model $model, ?string $customDescription = null): ActivityLog
    {
        $modelName = class_basename($model);
        $description = $customDescription ?? "{$modelName} created: " . $this->getModelIdentifier($model);
        
        return $this->log('created', $description, $model, [
            'model' => $modelName,
            'attributes' => $model->getAttributes(),
        ]);
    }

    /**
     * Log model update
     */
    public function logUpdated(Model $model, array $oldAttributes = [], ?string $customDescription = null): ActivityLog
    {
        $modelName = class_basename($model);
        $description = $customDescription ?? "{$modelName} updated: " . $this->getModelIdentifier($model);
        
        $changes = [];
        foreach ($model->getDirty() as $key => $value) {
            $changes[$key] = [
                'old' => $oldAttributes[$key] ?? $model->getOriginal($key),
                'new' => $value,
            ];
        }
        
        return $this->log('updated', $description, $model, [
            'model' => $modelName,
            'changes' => $changes,
        ]);
    }

    /**
     * Log model deletion
     */
    public function logDeleted(Model $model, ?string $customDescription = null): ActivityLog
    {
        $modelName = class_basename($model);
        $description = $customDescription ?? "{$modelName} deleted: " . $this->getModelIdentifier($model);
        
        return $this->log('deleted', $description, $model, [
            'model' => $modelName,
            'attributes' => $model->getAttributes(),
        ]);
    }

    /**
     * Log custom activity
     */
    public function logCustom(
        string $type,
        string $description,
        ?Model $subject = null,
        ?array $properties = null
    ): ActivityLog {
        return $this->log($type, $description, $subject, $properties);
    }

    /**
     * Get model identifier for display
     */
    private function getModelIdentifier(Model $model): string
    {
        // Try common identifier fields
        if ($model->getKeyName()) {
            $id = $model->getKey();
        } else {
            $id = $model->id ?? 'N/A';
        }

        // Try to get a name/title field
        $nameField = $model->name ?? $model->title ?? $model->subject ?? null;
        
        return $nameField ? "{$nameField} (ID: {$id})" : "ID: {$id}";
    }

    /**
     * Get recent activities
     */
    public function getRecentActivities(int $limit = 50, ?array $types = null, ?int $userId = null): \Illuminate\Database\Eloquent\Collection
    {
        $query = ActivityLog::with('user')->latest();

        if ($types) {
            $query->whereIn('type', $types);
        }

        if ($userId) {
            $query->where('user_id', $userId);
        }

        return $query->limit($limit)->get();
    }

    /**
     * Get activities for a specific subject
     */
    public function getSubjectActivities(Model $subject, int $limit = 20): \Illuminate\Database\Eloquent\Collection
    {
        return ActivityLog::where('subject_type', get_class($subject))
            ->where('subject_id', $subject->id)
            ->with('user')
            ->latest()
            ->limit($limit)
            ->get();
    }
}

