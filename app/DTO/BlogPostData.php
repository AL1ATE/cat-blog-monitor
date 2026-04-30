<?php

namespace App\DTO;

final readonly class BlogPostData
{
    public function __construct(
        public string $externalPostId,
        public string $title,
        public string $text,
        public float $rating,
        public array $reactions,
    ) {
    }
}