<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    // ---------------------------------------------------------------------
    // Mass assignment & casts
    // ---------------------------------------------------------------------

    protected $fillable = [
        'user_id',
        'body',
        'type',
        'link_url',
        'link_title',
        'link_description',
        'link_image',
        'link_domain',
        'visibility',
        'status',
        'is_edited',
        'event_id',
    ];

    protected $casts = [
        'is_edited'  => 'boolean',
        'hidden_at'  => 'datetime',
        'deleted_at' => 'datetime',
        'likes_count'    => 'integer',
        'comments_count' => 'integer',
        'shares_count'   => 'integer',
    ];

    // ---------------------------------------------------------------------
    // Relationships
    // ---------------------------------------------------------------------

    /**
     * The author of the post.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The event this post belongs to (if any).
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Categories attached to this post (many-to-many).
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(
            PostCategory::class,
            'post_category',
            'post_id',
            'category_id'
        );
    }

    /**
     * Free-form tags on this post.
     */
    public function tags(): HasMany
    {
        return $this->hasMany(PostTag::class);
    }

    /**
     * All media (images / videos) attached to this post.
     */
    public function media(): HasMany
    {
        return $this->hasMany(PostMedia::class);
    }

    /**
     * Comments on this post.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Likes on this post (polymorphic).
     */
    public function likes(): MorphMany
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    /**
     * Shares of this post.
     */
    public function shares(): HasMany
    {
        return $this->hasMany(Share::class);
    }

    /**
     * Reports against this post (polymorphic).
     */
    public function reports(): MorphMany
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    // ---------------------------------------------------------------------
    // Scopes
    // ---------------------------------------------------------------------

    /**
     * Only published posts (not hidden or removed).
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
     * Only posts authored by a specific user.
     */
    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Only posts of a given type (text, media, link, mixed).
     */
    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    /**
     * Only posts in a specific category (by slug).
     */
    public function scopeInCategory(Builder $query, string $slug): Builder
    {
        return $query->whereHas('categories', function (Builder $q) use ($slug) {
            $q->where('slug', $slug);
        });
    }

    /**
     * Only public posts (feed-visible to everyone).
     */
    public function scopePublic(Builder $query): Builder
    {
        return $query->where('visibility', 'public');
    }

    // ---------------------------------------------------------------------
    // Helpers
    // ---------------------------------------------------------------------

    /**
     * Is this post hidden by a moderator?
     */
    public function isHidden(): bool
    {
        return $this->status === 'hidden';
    }

    /**
     * Does this post have any media?
     */
    public function hasMedia(): bool
    {
        return $this->media()->exists();
    }

    /**
     * Primary category (first one) for display badges.
     */
    public function primaryCategory(): ?PostCategory
    {
        return $this->categories->first();
    }
}