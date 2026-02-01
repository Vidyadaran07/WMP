<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
        'description',
    ];

    /**
     * Get setting value by key (with caching)
     */
    public static function get($key, $default = null)
    {
        return cache()->remember("setting.{$key}", 3600, function () use ($key, $default) {
            $setting = self::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        });
    }

    /**
     * Set setting value by key (clears cache)
     */
    public static function set($key, $value, $type = 'text', $description = null)
    {
        $result = self::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'type' => $type,
                'description' => $description,
            ]
        );

        // Clear cache for this setting
        cache()->forget("setting.{$key}");

        return $result;
    }

    /**
     * Clear all settings cache
     */
    public static function clearCache()
    {
        $settings = self::pluck('key');
        foreach ($settings as $key) {
            cache()->forget("setting.{$key}");
        }
    }
}
