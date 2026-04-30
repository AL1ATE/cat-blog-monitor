<?php

namespace App\Console\Commands;

use App\Jobs\MonitorBlogJob;
use App\Models\MonitoredBlog;
use Illuminate\Console\Command;

class DispatchDueBlogMonitoringCommand extends Command
{
    protected $signature = 'blogs:monitor-due {--limit=500}';

    protected $description = 'Dispatch monitoring jobs for blogs that are due for monitoring';

    public function handle(): int
    {
        $limit = (int) $this->option('limit');

        $blogs = MonitoredBlog::query()
            ->where('next_monitoring_at', '<=', now())
            ->orderBy('next_monitoring_at')
            ->limit($limit)
            ->get(['id']);

        foreach ($blogs as $blog) {
            MonitorBlogJob::dispatch($blog->id);
        }

        $this->info("Dispatched {$blogs->count()} blog monitoring jobs.");

        return self::SUCCESS;
    }
}