<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ForumThread extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'body',
        'category',
        'is_pinned',
        'reply_count',
        'best_answer_comment_id',
    ];

    protected $casts = [
        'is_pinned' => 'boolean',
    ];

    public const CATEGORIES = [
        'umum',
        'career',
        'teknis',
        'internship',
        'interview',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ForumComment::class, 'thread_id');
    }

    public function bestAnswer(): BelongsTo
    {
        return $this->belongsTo(ForumComment::class, 'best_answer_comment_id');
    }
}
