<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ProductSubCategory extends Model
{
    protected $fillable = [
        'product_category_id',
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
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ProductSubCategory::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(ProductSubCategory::class, 'parent_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'product_sub_category_id');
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
