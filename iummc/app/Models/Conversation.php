<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_one_id',
        'user_two_id',
        'last_message_id',
        'last_message_at',
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    // ---------------------------------------------------------------------
    // Relationships
    // ---------------------------------------------------------------------

    public function userOne(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_one_id');
    }

    public function userTwo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_two_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->orderBy('created_at');
    }

    public function latestMessage(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'last_message_id');
    }

    // ---------------------------------------------------------------------
    // Helpers
    // ---------------------------------------------------------------------

    /**
     * The other participant, relative to the given user.
     */
    public function otherUser(User $user): ?User
    {
        if ($user->id === $this->user_one_id) {
            return $this->userTwo;
        }
        if ($user->id === $this->user_two_id) {
            return $this->userOne;
        }
        return null;
    }

    /**
     * Is the given user part of this conversation?
     */
    public function hasParticipant(User $user): bool
    {
        return in_array($user->id, [$this->user_one_id, $this->user_two_id], true);
    }

    // ---------------------------------------------------------------------
    // Scopes
    // ---------------------------------------------------------------------

    /**
     * Conversations that include the given user.
     */
    public function scopeForUser($query, int $userId)
    {
        return $query->where(function ($q) use ($userId) {
            $q->where('user_one_id', $userId)
              ->orWhere('user_two_id', $userId);
        });
    }

    /**
     * Ordered by latest message (newest first).
     */
    public function scopeRecent($query)
    {
        return $query->orderByDesc('last_message_at')
                     ->orderByDesc('id');
    }

    // ---------------------------------------------------------------------
    // Static helpers
    // ---------------------------------------------------------------------

    /**
     * Find or create a conversation between two users.
     * Always stores the lower user ID first.
     */
    public static function between(int $userA, int $userB): self
    {
        if ($userA === $userB) {
            throw new \InvalidArgumentException('Cannot create conversation with self.');
        }

        $one = min($userA, $userB);
        $two = max($userA, $userB);

        return static::firstOrCreate(
            ['user_one_id' => $one, 'user_two_id' => $two],
            ['last_message_at' => now()]
        );
    }
}