<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ServiceSubCategory extends Model
{
    protected $fillable = [
        'service_category_id',
        'parent_id',
        'name',
        'slug',
        'description',
        'icon',
        'image',
        'meta_title',
        'meta_description',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ServiceSubCategory::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(ServiceSubCategory::class, 'parent_id');
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'service_sub_category_id');
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($subcat) {
            if (empty($subcat->slug)) {
                $subcat->slug = Str::slug($subcat->name);
            }
        });

        static::updating(function ($subcat) {
            if ($subcat->isDirty('name') && empty($subcat->slug)) {
                $subcat->slug = Str::slug($subcat->name);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
