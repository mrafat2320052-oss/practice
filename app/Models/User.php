<?php

/*
 * Feature: Shared identity.
 * How it works: Connects authentication, profile and customer relationships; HashesPasswords supplies automatic password hashing.
 */

namespace App\Models;

use App\Features\Auth\Concerns\HashesPasswords;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

/** Shared data model: User. Relationships scope feature queries to their owner. */
class User extends Authenticatable
{
    use HasFactory;
    use HashesPasswords;
    use Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'password', 'account_type', 'profile_photo'];

    protected $hidden = ['password', 'remember_token'];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'customer_id');
    }

    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class, 'provider_id');
    }

    public function selections(): HasMany
    {
        return $this->hasMany(TaskAssignment::class, 'provider_id');
    }

    public function providerProfile(): HasOne
    {
        return $this->hasOne(ProviderProfile::class);
    }

    public function biddingPosts(): HasMany
    {
        return $this->hasMany(BiddingPost::class, 'customer_id');
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->profile_photo) {
            return null;
        }
        $name = basename($this->profile_photo);

        return preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D', $name) ? route('profile.photo', ['filename' => $name]) : null;
    }
}
