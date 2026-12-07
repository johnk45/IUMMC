<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'full_name',
        'email',
        'phone',
        'password',
        'role',
        'university_id',
        'is_active',
        'is_verified',
        'last_seen_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_seen_at'      => 'datetime',
        'is_active'         => 'boolean',
        'is_verified'       => 'boolean',
        'password'          => 'hashed',
    ];

    // ---------------------------------------------------------------------
    // Relationships
    // ---------------------------------------------------------------------

    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function reels(): HasMany
    {
        return $this->hasMany(Reel::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function following(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'follows',
            'follower_id',
            'following_id'
        )->withTimestamps();
    }

    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'follows',
            'following_id',
            'follower_id'
        )->withTimestamps();
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    public function accountLocks(): HasMany
    {
        return $this->hasMany(AccountLock::class);
    }
//event this user has organized

public function organizedEvents(): HasMany
{
return $this->hasMany(Event::class, 'organizer_id');
}

public function eventRsvps(): HasMany
{
return $this->hasMany(EventRsvp::class);
}


    // ---------------------------------------------------------------------
    // Helpers
    // ---------------------------------------------------------------------

    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    public function isStaff(): bool
    {
        return in_array($this->role, [
            'super_admin',
            'content_manager',
            'university_admin',
        ], true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isOnline(): bool
    {
        return $this->last_seen_at
            && $this->last_seen_at->diffInMinutes(now()) < 5;
    }

    // ---------------------------------------------------------------------
    // Activity accessors
    // ---------------------------------------------------------------------

    public function getActivityStatusAttribute(): string
    {
        return $this->formatActivity(short: true);
    }

    public function getActivityStatusLongAttribute(): string
    {
        return $this->formatActivity(short: false);
    }

    protected function formatActivity(bool $short): string
    {
        if (! $this->last_seen_at) {
            return 'Offline';
        }

        $seconds = $this->last_seen_at->diffInSeconds(now());

        if ($seconds < 120) {
            return 'Active now';
        }

        if ($seconds < 3600) {
            $m = (int) round($seconds / 60);
            return $short
                ? "Active {$m}m ago"
                : "Active {$m} minute" . ($m === 1 ? '' : 's') . " ago";
        }

        if ($seconds < 86400) {
            $h = (int) round($seconds / 3600);
            return $short
                ? "Active {$h}h ago"
                : "Active {$h} hour" . ($h === 1 ? '' : 's') . " ago";
        }

        return 'Active ' . $this->last_seen_at->diffForHumans();
    }

    // ---------------------------------------------------------------------
    // Scopes
    // ---------------------------------------------------------------------

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOnline(Builder $query): Builder
    {
        return $query->where('last_seen_at', '>=', now()->subMinutes(5));
    }

    public function scopeRole(Builder $query, string $role): Builder
    {
        return $query->where('role', $role);
    }

    public function scopeForUniversity(Builder $query, int $universityId): Builder
    {
        return $query->where('university_id', $universityId);
    }
}