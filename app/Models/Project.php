<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    use LogsActivity;
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'start_date',
        'end_date',
        'budget',
        'status',
        'progress',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'budget' => 'decimal:2',
        'progress' => 'integer',
    ];

    // Add accessor for formatted name (to match dashboard view expectations)
    public function getNameAttribute()
    {
        return $this->title;
    }

    // Add accessor for deadline (to match dashboard view expectations)
    public function getDeadlineAttribute()
    {
        return $this->end_date;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the tasks for this project
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(ProjectTask::class)->orderBy('order')->orderBy('created_at');
    }

    /**
     * Get the files for this project
     */
    public function files(): HasMany
    {
        return $this->hasMany(ProjectFile::class)->latest();
    }

    /**
     * Get the staff assigned to this project
     */
    public function staff(): BelongsToMany
    {
        return $this->belongsToMany(Staff::class, 'project_assignments')
                    ->withPivot('role')
                    ->withTimestamps();
    }

    /**
     * Get project assignments
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(ProjectAssignment::class);
    }
}
