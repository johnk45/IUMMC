<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Follow extends Model
{
    use HasFactory;

    // ---------------------------------------------------------------------
    // Mass assignment
    // ---------------------------------------------------------------------

    protected $fillable = [
        'follower_id',
        'following_id',
    ];

    // ---------------------------------------------------------------------
    // Relationships
    // ---------------------------------------------------------------------

    /**
     * The user who clicked "Follow".
     */
    public function follower(): BelongsTo
    {
        return $this->belongsTo(User::class, 'follower_id');
    }

    /**
     * The user being followed.
     */
    public function following(): BelongsTo
    {
        return $this->belongsTo(User::class, 'following_id');
    }

    // ---------------------------------------------------------------------
    // Scopes
    // ---------------------------------------------------------------------

    /**
     * Follows made by a specific user (their "following" list).
     */
    public function scopeByFollower(Builder $query, int $userId): Builder
    {
        return $query->where('follower_id', $userId);
    }

    /**
     * Follows targeting a specific user (their "followers" list).
     */
    public function scopeOfFollowing(Builder $query, int $userId): Builder
    {
        return $query->where('following_id', $userId);
    }

    /**
     * Newest follows first.
     */
    public function scopeRecent(Builder $query): Builder
    {
        return $query->orderByDesc('created_at');
    }

    // ---------------------------------------------------------------------
    // Static helpers
    // ---------------------------------------------------------------------

    /**
     * Are two users mutual friends?
     * Friends = A follows B AND B follows A.
     */
    public static function areFriends(int $userA, int $userB): bool
    {
        if ($userA === $userB) {
            return false;
        }

        $aFollowsB = static::query()
            ->where('follower_id', $userA)
            ->where('following_id', $userB)
            ->exists();

        if (! $aFollowsB) {
            return false;
        }

        return static::query()
            ->where('follower_id', $userB)
            ->where('following_id', $userA)
            ->exists();
    }

    /**
     * Check if $followerId follows $followingId.
     */
    public static function isFollowing(int $followerId, int $followingId): bool
    {
        return static::query()
            ->where('follower_id', $followerId)
            ->where('following_id', $followingId)
            ->exists();
    }
}