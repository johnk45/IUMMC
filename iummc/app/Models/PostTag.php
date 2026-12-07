<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostTag extends Model
{
    use HasFactory;

    // ---------------------------------------------------------------------
    // Mass assignment
    // ---------------------------------------------------------------------

    protected $fillable = [
        'post_id',
        'tag',
    ];

    // ---------------------------------------------------------------------
    // Relationships
    // ---------------------------------------------------------------------

    /**
     * The post this tag belongs to.
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    // ---------------------------------------------------------------------
    // Mutators
    // ---------------------------------------------------------------------

    /**
     * Normalize every tag before saving:
     *   - lowercase
     *   - strip leading #
     *   - trim whitespace
     */
    public function setTagAttribute(string $value): void
    {
        $this->attributes['tag'] = strtolower(
            ltrim(trim($value), '#')
        );
    }

    // ---------------------------------------------------------------------
    // Scopes
    // ---------------------------------------------------------------------

    /**
     * Filter by exact tag (case-insensitive).
     *
     * Usage: PostTag::withTag('charcoal')->get();
     */
    public function scopeWithTag($query, string $tag)
    {
        return $query->where('tag', strtolower(ltrim(trim($tag), '#')));
    }

    /**
     * Filter tags that start with a given prefix (for autocomplete).
     *
     * Usage: PostTag::startingWith('char')->get();
     */
    public function scopeStartingWith($query, string $prefix)
    {
        return $query->where('tag', 'LIKE', strtolower($prefix) . '%');
    }
}