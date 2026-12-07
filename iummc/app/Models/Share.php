<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Share extends Model
{
use HasFactory;

//---------------------------
//Mass assignment
//------------------------

protected $fillable =[
'user_id',
'post_id',
'caption',
];

//---------------------------
// Relationships
//-------------------
/**
* The userwho shared the post
*/
public function user(): BelongsTo
{
return $this->belongsTo(User::class);
}

/**
*The post that was shared
*/
public function post(): BelongsTo
{
return $this->belongsTo(Post::class);
}

//----------------------------------------
// scopes
//
/**
* Only shares of specific user
*/
 public function scopeByUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Only shares of a specific post.
     */
    public function scopeOfPost(Builder $query, int $postId): Builder
    {
        return $query->where('post_id', $postId);
    }

    /**
     * Newest shares first.
     */
    public function scopeRecent(Builder $query): Builder
    {
        return $query->orderByDesc('created_at');
    }
}












