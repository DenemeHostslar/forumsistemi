<?php

namespace App\Http\Controllers;

use App\Models\Forum;
use App\Models\Topic;
use App\Repositories\TopicRepository;
use App\Services\SeoService;
use Illuminate\View\View;

class ForumController
{
    public function __construct(private TopicRepository $topics, private SeoService $seo) {}

    public function index(): View
    {
        return view('forum.index', [
            'topics' => $this->topics->latestPublic(request()->only(['q', 'tag'])),
            'seo' => $this->seo->meta('ForumSistemi - Modern Forum Platformu', 'Profesyonel, hızlı, güvenli ve mobil uyumlu forum deneyimi.', url('/')),
        ]);
    }

    public function forum(Forum $forum): View
    {
        return view('forum.show', ['forum' => $forum, 'seo' => $this->seo->meta($forum->title, $forum->description ?? '', route('forums.show', $forum))]);
    }

    public function topic(Topic $topic): View
    {
        return view('topic.show', ['topic' => $topic->load('posts'), 'seo' => $this->seo->meta($topic->title, $topic->excerpt ?? '', route('topics.show', $topic))]);
    }
}
