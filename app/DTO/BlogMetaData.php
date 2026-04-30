<?php

namespace App\DTO;

final readonly class BlogMetaData
{
    public function __construct(
        public string $title,
        public float $rating,
        public string $catName,
        public string $author,
    ) {
    }
}