<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Topic extends Model
{
    protected $fillable = ['forum_id', 'user_id', 'title', 'slug', 'excerpt', 'status', 'is_pinned', 'is_announcement', 'is_solved', 'last_posted_at'];
    protected $casts = ['is_pinned' => 'boolean', 'is_announcement' => 'boolean', 'is_solved' => 'boolean', 'last_posted_at' => 'datetime'];

    public function forum(): BelongsTo { return $this->belongsTo(Forum::class); }
    public function posts(): HasMany { return $this->hasMany(Post::class); }
}
