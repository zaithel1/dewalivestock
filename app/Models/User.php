<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',           // optional
        'phone',           // required
        'location',        // optional
        'whatsapp',        // optional, for contact via WhatsApp
        'vehicle_type',    // optional, only for transporters
        'license_number',  // optional, only for transporters
        'experience',      // optional, years of experience for transporters
        'notes',           // optional, any additional info
        'password',
        'role_id',
    ];

    /**
     * The attributes that should be hidden for arrays.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Relationships
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    
    /**
     * Role check helpers
     */
    public function isAdmin(): bool
    {
        return $this->role->name === 'admin';
    }

    public function isSeller(): bool
    {
        return $this->role->name === 'seller';
    }

    public function isBuyer(): bool
    {
        return $this->role->name === 'buyer';
    }

    public function isTransporter(): bool
    {
        return $this->role->name === 'transporter';
    }

    public function getProfilePhotoUrlAttribute()
    {
        return $this->profile_photo_path
            ? asset('storage/' . $this->profile_photo_path)
            : null;
    }

    
    /**
     * Get dashboard route based on role
     */
    public function getDashboardRoute(): string
    {
        return match ($this->role->name) {
            'admin' => 'admin.dashboard',
            'seller' => 'seller.dashboard',
            'transporter' => 'transporter.dashboard',
            default => 'buyer.dashboard',
        };
    }
}
