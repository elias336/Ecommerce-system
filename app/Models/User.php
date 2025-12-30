<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'full_name',       // <-- changed from 'name'
        'email',
        'password',
        'phone',
        'is_verified',
        'profile_picture',
        'verified_at',
        'national_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'email_verified_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    // Accessor for profile photo full URL
    public function getProfilePhotoUrlAttribute()
    {
        if ($this->profile_picture) {
            return Storage::url($this->profile_picture);
        }
        return null; // or default avatar path
    }

    // Mutator to hash password automatically
    public function setPasswordAttribute($value)
    {
        if ($value) {
            $this->attributes['password'] = bcrypt($value);
        }
    }

    // Verification Request relationship
    public function verificationRequest()
    {
        return $this->hasOne(\App\Models\VerificationRequest::class);
    }
}
