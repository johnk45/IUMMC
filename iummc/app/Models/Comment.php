<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comment extends Model
{
    use HasFactory, SoftDeletes;

    // ---------------------------------------------------------------------
    // Mass assignment & casts
    // ---------------------------------------------------------------------

      protected $fillable = [
        'post_id',
        'user_id',
        'parent_id',
        'body',
        'status',
        'hidden_reason',
        'hidden_by',
        'hidden_at',
    ];

    protected $casts = [
        'hidden_at'    => 'datetime',
        'deleted_at'   => 'datetime',
        'likes_count'  => 'integer',
    ];

    // ---------------------------------------------------------------------
    // Relationships
    // ---------------------------------------------------------------------

    /**
     * The post this comment is on.
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    /**
     * The user who wrote this comment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The parent comment (if this is a reply).
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    /**
     * Replies to this comment.
     */
    public function replies(): HasMany
    {
        return $this->hasMany(Comment::class, 'parent_id')
                    ->orderBy('created_at');
    }

    /**
     * Likes on this comment (polymorphic).
     */
    public function likes(): MorphMany
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    /**
     * Reports against this comment (polymorphic).
     */
    public function reports(): MorphMany
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    // ---------------------------------------------------------------------
    // Scopes
    // ---------------------------------------------------------------------

    /**
     * Only published comments.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    /**
     * Only top-level comments (no parent) — good for paginated threads.
     */
    public function scopeTopLevel(Builder $query): Builder
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Newest first.
     */
    public function scopeRecent(Builder $query): Builder
    {
        return $query->orderByDesc('created_at');
    }

    /**
     * Oldest first — how comment threads are usually displayed.
     */
    public function scopeOldest(Builder $query): Builder
    {
        return $query->orderBy('created_at');
    }

    // ---------------------------------------------------------------------
    // Helpers
    // ---------------------------------------------------------------------

    /**
     * Is this a top-level comment?
     */
    public function isTopLevel(): bool
    {
        return $this->parent_id === null;
    }

    /**
     * Is this a reply to another comment?
     */
    public function isReply(): bool
    {
        return $this->parent_id !== null;
    }

    /**
     * How many levels deep is this comment?
     * 0 = top-level, 1 = reply, 2 = reply to reply, etc.
     */
    public function getDepthAttribute(): int
    {
        $depth = 0;
        $current = $this;

        while ($current->parent_id !== null) {
            $depth++;
            $current = $current->parent;

            if (! $current) {
                break;
            }

            if ($depth > 10) {
                break; // safety valve
            }
        }

        return $depth;
    }
}