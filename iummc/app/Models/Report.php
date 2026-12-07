<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Report extends Model
{
    use HasFactory;

    // ---------------------------------------------------------------------
    // Mass assignment & casts
    // ---------------------------------------------------------------------

    protected $fillable = [
        'reporter_id',
        'reportable_type',
        'reportable_id',
        'reason',
        'details',
        'status',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    // ---------------------------------------------------------------------
    // Relationships
    // ---------------------------------------------------------------------

    /**
     * The user who submitted the report.
     */
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    /**
     * The moderator who reviewed the report.
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * The reported item (Post, Comment, Reel, or User).
     */
    public function reportable(): MorphTo
    {
        return $this->morphTo();
    }

    // ---------------------------------------------------------------------
    // Scopes
    // ---------------------------------------------------------------------

    /**
     * Only reports pending review.
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    /**
     * Only resolved reports.
     */
    public function scopeResolved(Builder $query): Builder
    {
        return $query->whereIn('status', ['reviewed', 'dismissed', 'actioned']);
    }

    /**
     * Only reports of a specific reason.
     */
    public function scopeWithReason(Builder $query, string $reason): Builder
    {
        return $query->where('reason', $reason);
    }

    /**
     * Newest reports first — how moderation queues are typically sorted.
     */
    public function scopeRecent(Builder $query): Builder
    {
        return $query->orderByDesc('created_at');
    }

    // ---------------------------------------------------------------------
    // Helpers
    // ---------------------------------------------------------------------

    /**
     * Is this report still awaiting review?
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Has this report been resolved (any outcome)?
     */
    public function isResolved(): bool
    {
        return in_array($this->status, ['reviewed', 'dismissed', 'actioned'], true);
    }

    /**
     * Mark as reviewed without action.
     */
    public function markAsReviewed(int $moderatorId): void
    {
        $this->update([
            'status'      => 'reviewed',
            'reviewed_by' => $moderatorId,
            'reviewed_at' => now(),
        ]);
    }

    /**
     * Mark as actioned — content was removed or user was locked.
     */
    public function markAsActioned(int $moderatorId): void
    {
        $this->update([
            'status'      => 'actioned',
            'reviewed_by' => $moderatorId,
            'reviewed_at' => now(),
        ]);
    }

    /**
     * Dismiss — no violation found.
     */
    public function markAsDismissed(int $moderatorId): void
    {
        $this->update([
            'status'      => 'dismissed',
            'reviewed_by' => $moderatorId,
            'reviewed_at' => now(),
        ]);
    }
}