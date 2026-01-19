<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversion extends Model
{
    protected $fillable = [
        'share_id',
        'original_time',
        'from_timezone',
        'to_timezones',
    ];

    protected $casts = [
        'original_time' => 'datetime',
        'to_timezones' => 'array',
    ];
}
