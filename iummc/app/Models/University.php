<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class University extends Model
{
use HasFactory;

//-------------------------------
//Mass assignment & casts
//-------------------------------
 
/**
*Only these columns may be set via mass assignment
*(e.g University::create([...]) or $university->update([...]).
*/

protected $fillable = [
'name',
'short_name',
'country',
'city',
'logo_path',
'is_active',
];

/**
*Automatic type conversions when reading from / writing to the DB.
*/

protected $casts = [
'is_active' => 'boolean',
];

//------------------------------------------
//Relationshipa
//---------------------------------------

/**
* A university has many users (students,mentors,admins).
*/

public function users(): HasMany
{
return $this->hasMany(User::class);
}
//-----------------------------------------
//Only active universities
//Usage:
// University::active()->get();
//University::active()->orderBy('name')->get();
//----------------------------------------

public function scopeActive(Builder $query): Builder
{

return $query->where('is_active',true);

}

/**
* Search by name or shortname.
*
*Usage:
* University::search('Kisii')->get();
*/

public function scopeSearch(Builder $query, string $term): Builder
{
return $query->where(function ($q) use ($term) {
$q->where('name','LIKE',"%{$term}%")
->orWhere('short_name','LIKE',"%{$term}%");
});
}
}
