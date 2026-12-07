<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class PostMedia extends Model
{
use HasFactory;

//================================
//=========Mass assignment & casts ====
//==================

protected $fillable = [
'post_id',
'type',
'path',
'thumbnail_path',
'sort_order',
'alt_text',
];

protected $casts = [
'sort_order' => 'integer',
];


//------------------------------------
//Relationships
//---------------------------------
/**
/* The post this media belongs to
*/
public function post(): BelongsTo
{
return $this->belongsTo(Post::class);
}

//Accessors

/**
*Full public URL of the media file
*
*Usage: {{$media->url }}
*/

public function getUrlAttribute(): string
{
return Storage::disk('public')->url($this->path);

}
/**
* Full URL of the thumbnail(for videos).

public function getThumbnailUrlAttribute():  ?string
{
return $this->thumbnail_path
? Storage::disk('public')->url($this->thumbnail_path)
: null;
}

/**
* Is this an image?
*/
public function getIsImageAttribute(): bool
{
return $this->type === 'image';
}

/**
*Is this video?
*/
public function getIsVideoAttribute(): bool
{
return $this->type === 'video';
}

//--------------------------------
// scopes
//-------------------------------

/**
* Ordered by sort_order
*/
public function scopeOrdered($query)
{
return $query->orderBy('sort_order');
}

/**
*Only images
*/
public function scopeImages($query)
{
return $query->where('type','image');
}

/** 
* Only Videos
*/

public function scopeVideos($query)
{
return $query->where('type','video');
}
}
















