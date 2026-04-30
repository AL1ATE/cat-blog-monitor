<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MonitoredBlog extends Model
{
    protected $fillable = [
        'resource_code',
        'external_blog_id',
        'title',
        'rating',
        'cat_name',
        'author',
        'monitoring_frequency_hours',
        'last_monitored_at',
        'next_monitoring_at',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'decimal:2',
            'monitoring_frequency_hours' => 'integer',
            'last_monitored_at' => 'datetime',
            'next_monitoring_at' => 'datetime',
        ];
    }

    public function posts(): HasMany
    {
        return $this->hasMany(BlogPost::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(BlogMonitoringNotification::class);
    }
}