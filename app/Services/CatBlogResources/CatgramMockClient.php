<?php

namespace App\Services\CatBlogResources;

use App\Contracts\CatBlogResourceClientInterface;
use App\DTO\BlogMetaData;
use App\DTO\BlogPostData;

class CatgramMockClient implements CatBlogResourceClientInterface
{
    public function fetchBlogMeta(string $externalBlogId): BlogMetaData
    {
        return new BlogMetaData(
            title: 'Catgram Blog ' . $externalBlogId,
            rating: 4.80,
            catName: 'Barsik',
            author: 'Catgram Author',
        );
    }

    public function fetchBlogPosts(string $externalBlogId): array
    {
        return [
            new BlogPostData(
                externalPostId: 'catgram-post-1',
                title: 'Barsik sleeps on keyboard',
                text: 'Today Barsik blocked production deploy by sleeping on the keyboard.',
                rating: 4.90,
                reactions: [
                    'like' => 120,
                    'love' => 40,
                    'laugh' => 15,
                ],
            ),
            new BlogPostData(
                externalPostId: 'catgram-post-2',
                title: 'Barsik found a bug',
                text: 'The cat stared at the monitor and somehow found a missing semicolon.',
                rating: 4.70,
                reactions: [
                    'like' => 80,
                    'love' => 20,
                    'laugh' => 30,
                ],
            ),
        ];
    }
}