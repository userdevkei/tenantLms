<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Webhook extends Model
{
    use HasFactory;

    protected $fillable = [
        'event',
        'endpoint_url',
        'is_enabled',
        'headers',
        'description'
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'headers' => 'array',
    ];

    public function scopeEnabled($query)
    {
        return $query->where('is_enabled', true)->whereNotNull('endpoint_url');
    }

    public function logs()
    {
        return $this->hasMany(WebhookLog::class, 'event', 'event');
    }
}
