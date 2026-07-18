<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappTemplate extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'trigger_event',
        'content',
        'is_active',
        'auto_send',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'auto_send' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAutoSend($query)
    {
        return $query->where('auto_send', true)->where('is_active', true);
    }

    public function scopeForEvent($query, string $event)
    {
        return $query->where('trigger_event', $event)->where('is_active', true);
    }

    public function render(array $data = []): string
    {
        $content = $this->content;

        foreach ($data as $key => $value) {
            $content = str_replace(['{{' . $key . '}}', '{' . $key . '}'], (string) $value, $content);
        }

        return $content;
    }
}
