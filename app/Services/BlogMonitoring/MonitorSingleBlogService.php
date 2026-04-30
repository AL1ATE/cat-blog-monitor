<?php

namespace App\Services\BlogMonitoring;

use App\Models\MonitoredBlog;
use App\Services\CatBlogResources\CatBlogResourceClientResolver;
use Illuminate\Support\Facades\DB;

class MonitorSingleBlogService
{
    public function __construct(
        private readonly CatBlogResourceClientResolver $clientResolver,
        private readonly BlogPostSynchronizer $postSynchronizer,
    ) {
    }

    public function monitor(MonitoredBlog $blog): void
    {
        $client = $this->clientResolver->resolve($blog->resource_code);

        $meta = $client->fetchBlogMeta($blog->external_blog_id);
        $apiPosts = $client->fetchBlogPosts($blog->external_blog_id);

        DB::transaction(function () use ($blog, $meta, $apiPosts) {
            $blog->update([
                'title' => $meta->title,
                'rating' => $meta->rating,
                'cat_name' => $meta->catName,
                'author' => $meta->author,
            ]);

            $newPostsForNotification = $this->postSynchronizer->sync($blog, $apiPosts);

            $blog->notifications()->create([
                'new_posts' => $newPostsForNotification,
            ]);

            $blog->update([
                'last_monitored_at' => now(),
                'next_monitoring_at' => now()->addHours($blog->monitoring_frequency_hours),
            ]);
        });
    }
}