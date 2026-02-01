<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPreference extends Model
{
    protected $fillable = [
        'user_id',
        'key',
        'value',
    ];

    protected $casts = [
        'value' => 'array',
    ];

    /**
     * Get the user that owns the preference
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get or create a preference for a user
     */
    public static function getOrCreate(int $userId, string $key, $defaultValue = null)
    {
        $preference = self::where('user_id', $userId)
            ->where('key', $key)
            ->first();

        if (!$preference) {
            $preference = self::create([
                'user_id' => $userId,
                'key' => $key,
                'value' => $defaultValue,
            ]);
        }

        return $preference;
    }

    /**
     * Get preference value
     */
    public static function getValue(int $userId, string $key, $defaultValue = null)
    {
        $preference = self::where('user_id', $userId)
            ->where('key', $key)
            ->first();

        return $preference ? ($preference->value ?? $defaultValue) : $defaultValue;
    }

    /**
     * Set preference value
     */
    public static function setValue(int $userId, string $key, $value)
    {
        return self::updateOrCreate(
            ['user_id' => $userId, 'key' => $key],
            ['value' => $value]
        );
    }
}
