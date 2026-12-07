<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountLock extends Model
{
    use HasFactory;

    // ---------------------------------------------------------------------
    // Mass assignment & casts
    // ---------------------------------------------------------------------

    protected $fillable = [
        'user_id',
        'locked_by',
        'reason',
        'locked_at',
        'expires_at',
        'lifted_at',
        'lifted_by',
        'is_active',
    ];

    protected $casts = [
        'locked_at'  => 'datetime',
        'expires_at' => 'datetime',
        'lifted_at'  => 'datetime',
        'is_active'  => 'boolean',
    ];

    // ---------------------------------------------------------------------
    // Relationships
    // ---------------------------------------------------------------------

    /**
     * The user whose account was locked.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The staff member who issued the lock.
     */
    public function lockedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'locked_by');
    }

    /**
     * The staff member who lifted the lock early (if any).
     */
    public function liftedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'lifted_by');
    }

    // ---------------------------------------------------------------------
    // Scopes
    // ---------------------------------------------------------------------

    /**
     * Only currently active locks.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Only expired (but not yet closed) locks.
     */
    public function scopeExpired(Builder $query): Builder
    {
        return $query->where('is_active', true)
                     ->where('expires_at', '<=', now());
    }

    /**
     * Only locks that were lifted early.
     */
    public function scopeLifted(Builder $query): Builder
    {
        return $query->whereNotNull('lifted_at');
    }

    /**
     * Locks for a specific user.
     */
    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    // ---------------------------------------------------------------------
    // Helpers
    // ---------------------------------------------------------------------

    /**
     * Is this lock currently in effect?
     * Considers both is_active flag and expiration time.
     */
    public function isCurrentlyActive(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        return $this->expires_at->isFuture();
    }

    /**
     * Has this lock expired but not yet been marked inactive?
     */
    public function hasExpired(): bool
    {
        return $this->is_active && $this->expires_at->isPast();
    }

    /**
     * Duration of the lock in hours.
     */
    public function getDurationInHoursAttribute(): int
    {
        if (! $this->locked_at || ! $this->expires_at) {
            return 0;
        }

        return (int) round(
            $this->locked_at->diffInMinutes($this->expires_at) / 60
        );
    }

    /**
     * How much time remains (in human form).
     */
    public function getTimeRemainingAttribute(): string
    {
        if (! $this->isCurrentlyActive()) {
            return 'Expired';
        }

        return $this->expires_at->diffForHumans(now(), [
            'parts'  => 2,
            'short'  => true,
            'syntax' => \Carbon\CarbonInterface::DIFF_ABSOLUTE,
        ]);
    }

    // ---------------------------------------------------------------------
    // Actions
    // ---------------------------------------------------------------------

    /**
     * Lift the lock early.
     */
    public function lift(int $staffId): void
    {
        $this->update([
            'is_active'  => false,
            'lifted_at'  => now(),
            'lifted_by'  => $staffId,
        ]);
    }

    /**
     * Mark as expired (usually called by a scheduled job).
     */
    public function markExpired(): void
    {
        $this->update(['is_active' => false]);
    }
}