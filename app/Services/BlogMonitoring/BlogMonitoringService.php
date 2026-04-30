<?php

namespace App\Services\BlogMonitoring;

use App\Models\MonitoredBlog;
use App\Services\CatBlogResources\CatBlogResourceClientResolver;
use App\DTO\AddMonitoredBlogData;
use InvalidArgumentException;

class BlogMonitoringService
{
    public function __construct(
        private readonly CatBlogResourceClientResolver $clientResolver,
    ) {
    }

    public function addBlog(AddMonitoredBlogData $data): MonitoredBlog
    {
        $this->validateBusinessRules($data);

        $meta = $this->clientResolver
            ->resolve($data->resourceCode)
            ->fetchBlogMeta($data->externalBlogId);

        return MonitoredBlog::query()->create([
            'resource_code' => $data->resourceCode,
            'external_blog_id' => $data->externalBlogId,
            'title' => $meta->title,
            'rating' => $meta->rating,
            'cat_name' => $meta->catName,
            'author' => $meta->author,
            'monitoring_frequency_hours' => $data->monitoringFrequencyHours,
            'next_monitoring_at' => now(),
        ]);
    }

    private function validateBusinessRules(AddMonitoredBlogData $data): void
    {
        $supportedResources = $this->clientResolver->supportedResources();

        if (! in_array($data->resourceCode, $supportedResources, true)) {
            throw new InvalidArgumentException("Unsupported resource: {$data->resourceCode}");
        }

        if ($data->monitoringFrequencyHours < 4 || $data->monitoringFrequencyHours > 8) {
            throw new InvalidArgumentException('Monitoring frequency must be between 4 and 8 hours.');
        }
    }
}