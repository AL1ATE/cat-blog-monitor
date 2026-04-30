<?php

namespace App\Contracts;

use App\DTO\BlogMetaData;
use App\DTO\BlogPostData;

interface CatBlogResourceClientInterface
{
    public function fetchBlogMeta(string $externalBlogId): BlogMetaData;

    /**
     * @return BlogPostData[]
     */
    public function fetchBlogPosts(string $externalBlogId): array;

}