<?php

namespace App\Services\BlogMonitoring;

use App\DTO\BlogPostData;
use App\Models\BlogPost;
use App\Models\MonitoredBlog;

class BlogPostSynchronizer
{
    public function sync(MonitoredBlog $blog, array $apiPosts): array
    {
        $existingPosts = $blog->posts()
            ->get()
            ->keyBy('external_post_id');

        $apiPostsByExternalId = collect($apiPosts)
            ->keyBy(fn (BlogPostData $post) => $post->externalPostId);

        $newPostsForNotification = [];

        foreach ($apiPostsByExternalId as $externalPostId => $apiPost) {
            $postData = $this->postDataToArray($apiPost);

            /** @var BlogPost|null $existingPost */
            $existingPost = $existingPosts->get($externalPostId);

            if ($existingPost === null) {
                $blog->posts()->create($postData);

                $newPostsForNotification[] = [
                    'title' => $apiPost->title,
                    'rating' => $apiPost->rating,
                ];

                continue;
            }

            if ($this->postWasChanged($existingPost, $postData)) {
                $existingPost->update($postData);
            }
        }

        $blog->posts()
            ->whereNotIn('external_post_id', $apiPostsByExternalId->keys()->all())
            ->delete();

        return $newPostsForNotification;
    }

    private function postDataToArray(BlogPostData $post): array
    {
        return [
            'external_post_id' => $post->externalPostId,
            'title' => $post->title,
            'text' => $post->text,
            'rating' => $post->rating,
            'reactions' => $post->reactions,
        ];
    }

    private function postWasChanged(BlogPost $post, array $newData): bool
    {
        return $post->title !== $newData['title']
            || $post->text !== $newData['text']
            || (float) $post->rating !== (float) $newData['rating']
            || $post->reactions !== $newData['reactions'];
    }
}