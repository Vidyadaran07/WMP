<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RazorpayCredential extends Model
{
    protected $fillable = [
        'key_id',
        'key_secret',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $hidden = [
        'key_secret', // Don't expose in JSON
    ];
}
