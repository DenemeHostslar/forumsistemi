<?php

namespace App\Services;

class SeoService
{
    public function meta(string $title, string $description, string $canonical, array $extra = []): array
    {
        return array_merge([
            'title' => $title,
            'description' => str($description)->limit(155)->toString(),
            'canonical' => $canonical,
            'og:type' => 'website',
            'og:title' => $title,
            'og:description' => $description,
            'twitter:card' => 'summary_large_image',
            'schema' => ['@context' => 'https://schema.org', '@type' => 'DiscussionForumPosting'],
        ], $extra);
    }
}
