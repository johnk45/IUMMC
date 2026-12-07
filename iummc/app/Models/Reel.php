<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reel extends Model
{
    use HasFactory, SoftDeletes;

    // ---------------------------------------------------------------------
    // Mass assignment & casts
    // ---------------------------------------------------------------------

    protected $fillable = [
        'user_id',
        'video_path',
        'thumbnail_path',
        'caption',
        'duration',
        'audio_track',
        'remix_of',
        'visibility',
        'status',
    ];

    protected $casts = [
        'duration'       => 'integer',
        'hidden_at'      => 'datetime',
        'deleted_at'     => 'datetime',
        'views_count'    => 'integer',
        'likes_count'    => 'integer',
        'comments_count' => 'integer',
        'shares_count'   => 'integer',
    ];

    // ---------------------------------------------------------------------
    // Relationships
    // ---------------------------------------------------------------------

    /**
     * The creator of this Reel.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The original Reel this one is a remix of (if any).
     */
    public function originalReel(): BelongsTo
    {
        return $this->belongsTo(Reel::class, 'remix_of');
    }

    /**
     * All Reels that remix this one.
     */
    public function remixes(): HasMany
    {
        return $this->hasMany(Reel::class, 'remix_of');
    }

    /**
     * Likes on this Reel (polymorphic).
     */
    public function likes(): MorphMany
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    /**
     * Reports against this Reel (polymorphic).
     */
    public function reports(): MorphMany
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    // ---------------------------------------------------------------------
    // Scopes
    // ---------------------------------------------------------------------

    /**
     * Only published Reels.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    /**
     * Newest first.
     */
    public function scopeRecent(Builder $query): Builder
    {
        return $query->orderByDesc('created_at');
    }

    /**
     * Most viewed first — for the trending feed.
     */
    public function scopeTrending(Builder $query): Builder
    {
        return $query->orderByDesc('views_count');
    }

    /**
     * Only remixes.
     */
    public function scopeRemixes(Builder $query): Builder
    {
        return $query->whereNotNull('remix_of');
    }

    /**
     * Only original (non-remix) Reels.
     */
    public function scopeOriginals(Builder $query): Builder
    {
        return $query->whereNull('remix_of');
    }

    /**
     * Only public Reels.
     */
    public function scopePublic(Builder $query): Builder
    {
        return $query->where('visibility', 'public');
    }

    // ---------------------------------------------------------------------
    // Helpers
    // ---------------------------------------------------------------------

    /**
     * Is this a remix?
     */
    public function isRemix(): bool
    {
        return $this->remix_of !== null;
    }

    /**
     * Duration formatted as mm:ss.
     *
     * Usage: {{ $reel->formatted_duration }}
     */
    public function getFormattedDurationAttribute(): string
    {
        if (! $this->duration) {
            return '0:00';
        }

        $minutes = (int) floor($this->duration / 60);
        $seconds = $this->duration % 60;

        return sprintf('%d:%02d', $minutes, $seconds);
    }
}