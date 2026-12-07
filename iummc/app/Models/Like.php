<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Like extends Model
{
use HasFactory;

//=====================================
// ==Mass assignment
//==========================
protected $fillable = [
'user_id',
'likeable_type',
'likeable_id',
'reaction_type',
];

//==================================
//Relationships
//===============================

/**
*The user who gave this like
*/
public function user(): BelongsTo
{
return $this->belongsTo(User::class);
}
/**
* The item that was liked (Post,Comment,or Reel).
*/
public function likeable(): MorphTo
{
return $this->morphTo();
}

//===========================
//==Scopes
//==========================
/**
* Filter by reaction type
*/
public function scopeWithReaction(Builder $query,string $reaction):Builder
{
return $query->where('reaction_type',$reaction);
}

/**
*Only likes made by a specific
*/

public function scopeFromUser(Builder $query, int $userId): Builder
{
return $query->where('user_id', $userId);
}

/**
*Filter by the type of the liked item.
*/
public function scopeOfType(Builder $query, string $type): Builder
{
return $query->where('likeable_type',$type);
}

//----------------------------------------------
//Helpers
//--------------------------------------------
/**
*Is this a positive reaction
*/
public function isPositive():bool
{
return in_array($this->reaction_type, [
'like',
'love',
'amen',
],true);
}

/** 
* Emoji for this reaction
* Usage: {{ $like->emoji }}
*/
public function getEmojiAttribute(): string
{
return match ($this->reaction_type){
            'like'    => '👍',
            'love'    => '❤️',
            'amen'    => '🙏',
            'praying' => '🙏',
            'wow'     => '😮',
            'sad'     => '😢',
            default   => '👍',
};
}
}





















