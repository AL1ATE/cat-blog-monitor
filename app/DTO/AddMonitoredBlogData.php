<?php
namespace App\DTO;

final readonly class AddMonitoredBlogData
{
    public function __construct(
        public string $resourceCode,
        public string $externalBlogId,
        public int $monitoringFrequencyHours,
    ) {
    }
}