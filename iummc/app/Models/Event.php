<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'organizer_id',
        'title',
        'slug',
        'description',
        'short_description',
        'category',
        'starts_at',
        'ends_at',
        'venue',
        'city',
        'country',
        'cover_photo',
        'capacity',
        'status',
        'is_featured',
    ];

    protected $casts = [
        'starts_at'   => 'datetime',
        'ends_at'     => 'datetime',
        'is_featured' => 'boolean',
        'capacity'    => 'integer',
        'rsvp_count'  => 'integer',
    ];

    // ---------------------------------------------------------------------
    // Relationships
    // ---------------------------------------------------------------------

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function rsvps(): HasMany
    {
        return $this->hasMany(EventRsvp::class);
    }

    public function goingRsvps(): HasMany
    {
        return $this->hasMany(EventRsvp::class)->where('status', 'going');
    }

    public function interestedRsvps(): HasMany
    {
        return $this->hasMany(EventRsvp::class)->where('status', 'interested');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    // ---------------------------------------------------------------------
    // Helpers
    // ---------------------------------------------------------------------

    public function isPast(): bool
    {
        return $this->starts_at->isPast();
    }

    public function isUpcoming(): bool
    {
        return $this->starts_at->isFuture();
    }

    public function isMultiDay(): bool
    {
        return $this->ends_at && $this->ends_at->diffInDays($this->starts_at) > 0;
    }

    public function getDateRangeAttribute(): string
    {
        if (! $this->ends_at || $this->starts_at->isSameDay($this->ends_at)) {
            return $this->starts_at->format('M j, Y · g:i A');
        }

        if ($this->starts_at->isSameMonth($this->ends_at)) {
            return $this->starts_at->format('M j') . '–' . $this->ends_at->format('j, Y');
        }

        return $this->starts_at->format('M j') . ' – ' . $this->ends_at->format('M j, Y');
    }

    public function getLocationAttribute(): ?string
    {
        $parts = array_filter([$this->venue, $this->city, $this->country]);
        return count($parts) ? implode(', ', $parts) : null;
    }

    public function isFull(): bool
    {
        return $this->capacity && $this->rsvp_count >= $this->capacity;
    }

    public function userRsvp(?User $user): ?EventRsvp
    {
        if (! $user) return null;
        return $this->rsvps()->where('user_id', $user->id)->first();
    }

    public function hasRsvpFrom(User $user): bool
    {
        return $this->rsvps()->where('user_id', $user->id)->exists();
    }

    // ---------------------------------------------------------------------
    // Scopes
    // ---------------------------------------------------------------------

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('starts_at', '>=', now())
                     ->orderBy('starts_at');
    }

    public function scopePast(Builder $query): Builder
    {
        return $query->where('starts_at', '<', now())
                     ->orderByDesc('starts_at');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    // ---------------------------------------------------------------------
    // Route binding — use slug
    // ---------------------------------------------------------------------

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}