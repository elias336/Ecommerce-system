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
        'full_name',
        'email',
        'password',
        'phone',
        'is_verified',
        'profile_picture',
        'verified_at',
        'national_id',
        'account_number',
        'status',
        'ban_reason', // Add this field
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

    // ==================== BAN/UNBAN FUNCTIONALITY ====================

    /**
     * Check if user is banned
     */
    public function isBanned(): bool
    {
        return $this->status === 'banned';
    }

    /**
     * Check if user is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if user is inactive
     */
    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }

    /**
     * Ban the user with a reason
     */
    public function ban(string $reason = null): bool
    {
        return $this->update([
            'status' => 'banned',
            'ban_reason' => $reason,
        ]);
    }

    /**
     * Unban the user
     */
    public function unban(): bool
    {
        return $this->update([
            'status' => 'active',
            'ban_reason' => null,
        ]);
    }

    /**
     * Get ban status with reason
     */
    public function getBanStatus(): array
    {
        return [
            'is_banned' => $this->isBanned(),
            'status' => $this->status,
            'ban_reason' => $this->ban_reason,
        ];
    }

    /**
     * Scope for banned users
     */
    public function scopeBanned($query)
    {
        return $query->where('status', 'banned');
    }

    /**
     * Scope for active users
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for inactive users
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClass(): string
    {
        switch ($this->status) {
            case 'banned':
                return 'badge-banned';
            case 'active':
                return $this->is_verified ? 'badge-verified' : 'badge-active';
            case 'inactive':
                return 'badge-inactive';
            default:
                return 'badge-pending';
        }
    }

    /**
     * Get status badge icon
     */
    public function getStatusBadgeIcon(): string
    {
        switch ($this->status) {
            case 'banned':
                return 'fas fa-user-slash';
            case 'active':
                return $this->is_verified ? 'fas fa-check-circle' : 'fas fa-circle';
            case 'inactive':
                return 'fas fa-clock';
            default:
                return 'fas fa-clock';
        }
    }

    /**
     * Get status display text
     */
    public function getStatusDisplay(): string
    {
        switch ($this->status) {
            case 'banned':
                return 'Banned';
            case 'active':
                return $this->is_verified ? 'Verified' : 'Active';
            case 'inactive':
                return 'Inactive';
            default:
                return 'Pending';
        }
    }

    /**
     * Verify the user
     */
    public function verify(): bool
    {
        return $this->update([
            'is_verified' => true,
            'verified_at' => now(),
        ]);
    }

    /**
     * Unverify the user
     */
    public function unverify(): bool
    {
        return $this->update([
            'is_verified' => false,
            'verified_at' => null,
        ]);
    }
}
