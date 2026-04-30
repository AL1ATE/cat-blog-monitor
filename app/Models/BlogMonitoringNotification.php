<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlogMonitoringNotification extends Model
{
    protected $fillable = [
        'monitored_blog_id',
        'new_posts',
    ];

    protected function casts(): array
    {
        return [
            'new_posts' => 'array',
        ];
    }

    public function monitoredBlog(): BelongsTo
    {
        return $this->belongsTo(MonitoredBlog::class);
    }
}