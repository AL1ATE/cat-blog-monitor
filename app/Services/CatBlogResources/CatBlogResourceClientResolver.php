<?php

namespace App\Services\CatBlogResources;

use App\Contracts\CatBlogResourceClientInterface;
use InvalidArgumentException;

class CatBlogResourceClientResolver
{
    public function __construct(
        private readonly CatgramMockClient $catgramClient,
        private readonly MeowSpaceMockClient $meowSpaceClient,
    ) {
    }

    public function resolve(string $resourceCode): CatBlogResourceClientInterface
    {
        return match ($resourceCode) {
            'catgram' => $this->catgramClient,
            'meowspace' => $this->meowSpaceClient,
            default => throw new InvalidArgumentException("Unsupported resource: {$resourceCode}"),
        };
    }

    public function supportedResources(): array
    {
        return [
            'catgram',
            'meowspace',
        ];
    }
}