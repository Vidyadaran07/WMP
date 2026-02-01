<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'subject_type',
        'subject_id',
        'description',
        'properties',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'properties' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that performed the activity
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the subject of the activity (polymorphic)
     */
    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get activity icon based on type
     */
    public function getIconAttribute(): string
    {
        return match($this->type) {
            'created' => '➕',
            'updated' => '✏️',
            'deleted' => '🗑️',
            'viewed' => '👁️',
            'logged_in' => '🔐',
            'logged_out' => '🚪',
            'sent' => '📧',
            'paid' => '💳',
            'approved' => '✅',
            'rejected' => '❌',
            'assigned' => '👤',
            'commented' => '💬',
            default => '📝',
        };
    }

    /**
     * Get activity color based on type
     */
    public function getColorClassAttribute(): string
    {
        return match($this->type) {
            'created' => 'text-blue-600 bg-blue-100',
            'updated' => 'text-yellow-600 bg-yellow-100',
            'deleted' => 'text-red-600 bg-red-100',
            'viewed' => 'text-gray-600 bg-gray-100',
            'logged_in' => 'text-green-600 bg-green-100',
            'logged_out' => 'text-gray-600 bg-gray-100',
            'sent' => 'text-purple-600 bg-purple-100',
            'paid' => 'text-emerald-600 bg-emerald-100',
            'approved' => 'text-green-600 bg-green-100',
            'rejected' => 'text-red-600 bg-red-100',
            'assigned' => 'text-indigo-600 bg-indigo-100',
            'commented' => 'text-cyan-600 bg-cyan-100',
            default => 'text-gray-600 bg-gray-100',
        };
    }
}
