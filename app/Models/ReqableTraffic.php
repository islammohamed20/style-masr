<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReqableTraffic extends Model
{
    protected $table = 'reqable_traffic';

    protected $fillable = [
        'session_id',
        'method',
        'url',
        'host',
        'scheme',
        'status',
        'content_type',
        'request_body_size',
        'response_body_size',
        'time',
        'started_at',
        'raw_entry',
    ];

    protected $casts = [
        'raw_entry' => 'array',
        'started_at' => 'datetime',
        'status' => 'integer',
        'time' => 'integer',
        'request_body_size' => 'integer',
        'response_body_size' => 'integer',
    ];
}
