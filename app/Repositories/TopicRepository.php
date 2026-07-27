<?php

namespace App\Repositories;

use App\Models\Topic;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TopicRepository
{
    public function latestPublic(array $filters = []): LengthAwarePaginator
    {
        return Topic::query()
            ->with(['forum'])
            ->when($filters['tag'] ?? null, fn ($query, $tag) => $query->whereJsonContains('tags', $tag))
            ->when($filters['q'] ?? null, fn ($query, $q) => $query->whereFullText(['title', 'excerpt'], $q))
            ->orderByDesc('is_announcement')
            ->orderByDesc('is_pinned')
            ->orderByDesc('last_posted_at')
            ->paginate(20);
    }
}
