<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DripCampaign extends Model
{
    protected $fillable = [
        'name',
        'description',
        'trigger_type',
        'delay_minutes',
        'channel',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'delay_minutes' => 'integer',
    ];

    public function emails(): HasMany
    {
        return $this->hasMany(DripCampaignEmail::class)->orderBy('sequence_order');
    }

    public function activeEmails(): HasMany
    {
        return $this->hasMany(DripCampaignEmail::class)->where('is_active', true)->orderBy('sequence_order');
    }
}
