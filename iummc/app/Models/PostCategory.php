<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Builder;

class PostCategory extends Model
{
    use HasFactory;

    // ---------------------------------------------------------------------
    // Mass assignment & casts
    // ---------------------------------------------------------------------

    protected $fillable = [
        'name',
        'slug',
        'icon',
        'color',
        'description',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    // ---------------------------------------------------------------------
    // Relationships
    // ---------------------------------------------------------------------

    /**
     * A category has many posts.
     * Many-to-many via the `post_category` pivot table.
     */
    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(
            Post::class,      // related model
            'post_category',  // pivot table
            'category_id',    // this model's FK on the pivot
            'post_id'         // related model's FK on the pivot
        );
    }

    // ---------------------------------------------------------------------
    // Scopes
    // ---------------------------------------------------------------------

    /**
     * Only active categories, ordered by sort_order.
     *
     * Usage:
     *   PostCategory::active()->get();
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    // ---------------------------------------------------------------------
    // Route model binding — use slug instead of id in URLs
    // ---------------------------------------------------------------------

    /**
     * When Laravel resolves a route parameter to a PostCategory,
     * it will look up by `slug` instead of `id`.
     *
     * Example: /categories/gods-word → PostCategory where slug = 'gods-word'
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}