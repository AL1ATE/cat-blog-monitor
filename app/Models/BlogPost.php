<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlogPost extends Model
{
    protected $fillable = [
        'monitored_blog_id',
        'external_post_id',
        'title',
        'text',
        'rating',
        'reactions',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'decimal:2',
            'reactions' => 'array',
        ];
    }

    public function monitoredBlog(): BelongsTo
    {
        return $this->belongsTo(MonitoredBlog::class);
    }
}