<?php

namespace Database\Seeders;

use App\Services\BlogMonitoring\BlogMonitoringService;
use App\DTO\AddMonitoredBlogData;
use Illuminate\Database\Seeder;

class MonitoredBlogSeeder extends Seeder
{
    public function run(): void
    {
        $service = app(BlogMonitoringService::class);

        $blogs = [
            ['catgram', 'blog_100', 4],
            ['catgram', 'blog_200', 6],
            ['meowspace', 'blog_300', 8],
        ];

        foreach ($blogs as [$resourceCode, $externalBlogId, $frequency]) {
            try {
                $service->addBlog(new AddMonitoredBlogData(
                    resourceCode: $resourceCode,
                    externalBlogId: $externalBlogId,
                    monitoringFrequencyHours: $frequency,
                ));
            } catch (\Throwable) {
            }
        }
    }
}