<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    use HasFactory;

    // ---------------------------------------------------------------------
    // Mass assignment & casts
    // ---------------------------------------------------------------------

    protected $fillable = [
        'user_id',
        'profile_photo',
        'cover_photo',
        'bio',
        'course',
        'year_of_study',
        'gender',
        'interests',
        'missionary_experience',
        'location',
        'ministry_focus',
        'availability',
        'languages',
        'certifications',
    ];

    protected $casts = [
        'interests'     => 'array',      // JSON ↔ PHP array
        'languages'     => 'array',      // JSON ↔ PHP array
        'year_of_study' => 'integer',
    ];

    // ---------------------------------------------------------------------
    // Relationships
    // ---------------------------------------------------------------------

    /**
     * A profile belongs to one user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ---------------------------------------------------------------------
    // Accessors
    // ---------------------------------------------------------------------

    /**
     * Convenience accessor: $profile->name
     * Delegates to the parent User's display name.
     */
    public function getNameAttribute(): string
    {
        if (! $this->relationLoaded('user') && ! $this->user) {
            return 'Unknown';
        }

        return $this->user->full_name
            ?? $this->user->name
            ?? 'Unknown';
    }

    /**
     * Convenience accessor: $profile->university
     * Shortcut to the parent User's university.
     */
    public function getUniversityAttribute(): ?University
    {
        return $this->user?->university;
    }

    /**
     * Convenience accessor: $profile->is_available
     */
    public function getIsAvailableAttribute(): bool
    {
        return $this->availability === 'available';
    }

    // ---------------------------------------------------------------------
    // Helper methods
    // ---------------------------------------------------------------------

    /**
     * Percentage (0-100) of profile fields filled in.
     * Used for the "profile completeness" indicator.
     *
     * Usage: {{ $profile->completeness }}%
     */
    public function getCompletenessAttribute(): int
    {
        $fields = [
            'profile_photo',
            'cover_photo',
            'bio',
            'course',
            'year_of_study',
            'location',
            'ministry_focus',
            'missionary_experience',
        ];

        $filled = 0;
        foreach ($fields as $field) {
            if (! empty($this->$field)) {
                $filled++;
            }
        }

        // Languages and interests are JSON; treat them separately.
        if (! empty($this->languages))    $filled++;
        if (! empty($this->interests))    $filled++;

        $total = count($fields) + 2;

        return (int) round(($filled / $total) * 100);
    }

    // ---------------------------------------------------------------------
    // Scopes
    // ---------------------------------------------------------------------

    /**
     * Only profiles available for missions.
     *
     * Usage: Profile::available()->get();
     */
    public function scopeAvailable($query)
    {
        return $query->where('availability', 'available');
    }

    /**
     * Filter by ministry focus.
     */
    public function scopeMinistryFocus($query, string $focus)
    {
        return $query->where('ministry_focus', $focus);
    }
}