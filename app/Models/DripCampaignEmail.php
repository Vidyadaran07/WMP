<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DripCampaignEmail extends Model
{
    protected $fillable = [
        'drip_campaign_id',
        'subject',
        'body',
        'sequence_order',
        'delay_minutes',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'delay_minutes' => 'integer',
        'sequence_order' => 'integer',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(DripCampaign::class, 'drip_campaign_id');
    }
}

