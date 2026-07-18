<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiUsageLog extends Model
{
    protected $fillable = [
        'endpoint',
        'method',
        'parameters',
        'response_time',
        'success',
        'status_code',
        'error_message',
        'cache_hit',
    ];

    protected $casts = [
        'parameters' => 'array',
        'success' => 'boolean',
        'cache_hit' => 'boolean',
    ];

    public $timestamps = false;
}
