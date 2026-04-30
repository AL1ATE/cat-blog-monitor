<?php

namespace App\Jobs;

use App\Models\MonitoredBlog;
use App\Services\BlogMonitoring\MonitorSingleBlogService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class MonitorBlogJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly int $blogId,
    ) {
    }

    public function handle(MonitorSingleBlogService $monitorService): void
    {
        $blog = MonitoredBlog::query()->find($this->blogId);

        if ($blog === null) {
            return;
        }

        $monitorService->monitor($blog);
    }
}