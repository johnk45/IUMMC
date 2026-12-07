<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModerationLog extends Model
{
    use HasFactory;

    // ---------------------------------------------------------------------
    // Mass assignment & casts
    // ---------------------------------------------------------------------

    protected $fillable = [
        'moderator_id',
        'action',
        'target_type',
        'target_id',
        'reason',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    // ---------------------------------------------------------------------
    // Relationships
    // ---------------------------------------------------------------------

    /**
     * The staff member who performed the action.
     */
    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderator_id');
    }

    // ---------------------------------------------------------------------
    // Scopes
    // ---------------------------------------------------------------------

    /**
     * Logs for a specific action type.
     */
    public function scopeOfAction(Builder $query, string $action): Builder
    {
        return $query->where('action', $action);
    }

    /**
     * Logs by a specific moderator.
     */
    public function scopeByModerator(Builder $query, int $moderatorId): Builder
    {
        return $query->where('moderator_id', $moderatorId);
    }

    /**
     * Logs targeting a specific item.
     */
    public function scopeForTarget(Builder $query, string $type, int $id): Builder
    {
        return $query->where('target_type', $type)
                     ->where('target_id', $id);
    }

    /**
     * Newest logs first.
     */
    public function scopeRecent(Builder $query): Builder
    {
        return $query->orderByDesc('created_at');
    }

    // ---------------------------------------------------------------------
    // Static log helpers — one method per action
    // ---------------------------------------------------------------------

    /**
     * Log a post hidden action.
     */
    public static function logPostHidden(int $moderatorId, Post $post, string $reason): self
    {
        return static::create([
            'moderator_id' => $moderatorId,
            'action'       => 'hide_post',
            'target_type'  => Post::class,
            'target_id'    => $post->id,
            'reason'       => $reason,
            'metadata'     => [
                'body'       => $post->body,
                'user_id'    => $post->user_id,
                'media_type' => $post->type,
            ],
        ]);
    }

    /**
     * Log a post deleted action.
     */
    public static function logPostDeleted(int $moderatorId, Post $post, string $reason): self
    {
        return static::create([
            'moderator_id' => $moderatorId,
            'action'       => 'delete_post',
            'target_type'  => Post::class,
            'target_id'    => $post->id,
            'reason'       => $reason,
            'metadata'     => [
                'body'    => $post->body,
                'user_id' => $post->user_id,
            ],
        ]);
    }

    /**
     * Log a comment hidden action.
     */
    public static function logCommentHidden(int $moderatorId, Comment $comment, string $reason): self
    {
        return static::create([
            'moderator_id' => $moderatorId,
            'action'       => 'hide_comment',
            'target_type'  => Comment::class,
            'target_id'    => $comment->id,
            'reason'       => $reason,
            'metadata'     => [
                'body'    => $comment->body,
                'user_id' => $comment->user_id,
            ],
        ]);
    }

    /**
     * Log an account lock.
     */
    public static function logAccountLocked(int $moderatorId, User $user, string $reason, int $hours): self
    {
        return static::create([
            'moderator_id' => $moderatorId,
            'action'       => 'lock_account',
            'target_type'  => User::class,
            'target_id'    => $user->id,
            'reason'       => $reason,
            'metadata'     => [
                'duration_hours' => $hours,
                'user_email'     => $user->email,
            ],
        ]);
    }

    /**
     * Log an account unlock.
     */
    public static function logAccountUnlocked(int $moderatorId, User $user, string $reason): self
    {
        return static::create([
            'moderator_id' => $moderatorId,
            'action'       => 'unlock_account',
            'target_type'  => User::class,
            'target_id'    => $user->id,
            'reason'       => $reason,
        ]);
    }
}
