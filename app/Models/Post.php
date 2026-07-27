<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    protected $fillable = ['topic_id', 'user_id', 'body_markdown', 'body_html', 'revision', 'is_solution'];
    protected $casts = ['is_solution' => 'boolean'];

    public function topic(): BelongsTo { return $this->belongsTo(Topic::class); }
}
