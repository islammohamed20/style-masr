<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SheinSyncBatch extends Model
{
    protected $fillable = [
        'status',
        'total',
        'processed',
        'succeeded',
        'failed',
        'skipped',
        'batch_size',
        'force',
        'errors',
        'started_at',
        'finished_at',
    ];

    protected $casts = [
        'force'      => 'boolean',
        'started_at' => 'datetime',
        'finished_at'=> 'datetime',
    ];

    public function isActive(): bool
    {
        return in_array($this->status, ['pending', 'running']);
    }
}
