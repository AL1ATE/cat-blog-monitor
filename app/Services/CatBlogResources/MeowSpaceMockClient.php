<?php

namespace App\Services\CatBlogResources;

use App\Contracts\CatBlogResourceClientInterface;
use App\DTO\BlogMetaData;
use App\DTO\BlogPostData;

class MeowSpaceMockClient implements CatBlogResourceClientInterface
{
    public function fetchBlogMeta(string $externalBlogId): BlogMetaData
    {
        return new BlogMetaData(
            title: 'MeowSpace Blog ' . $externalBlogId,
            rating: 4.55,
            catName: 'Murka',
            author: 'MeowSpace Author',
        );
    }

    public function fetchBlogPosts(string $externalBlogId): array
    {
        return [
            new BlogPostData(
                externalPostId: 'meowspace-post-1',
                title: 'Murka reviews new box',
                text: 'The box is better than any expensive cat bed.',
                rating: 4.95,
                reactions: [
                    'like' => 200,
                    'love' => 100,
                    'wow' => 25,
                ],
            ),
            new BlogPostData(
                externalPostId: 'meowspace-post-2',
                title: 'Murka ignores premium food',
                text: 'Murka decided that cheap food tastes better today.',
                rating: 4.30,
                reactions: [
                    'like' => 50,
                    'sad' => 5,
                ],
            ),
        ];
    }
}