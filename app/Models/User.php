<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'company',
        'address',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Helper methods
    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isEventOrganizer(): bool
    {
        return $this->role === 'event_organizer';
    }

    public function isClient(): bool
    {
        return $this->role === 'client';
    }

    // Relationships - Event yang dibuat oleh EO
    public function events()
    {
        return $this->hasMany(Event::class, 'user_id');
    }

    // Relationships - Event yang dimiliki oleh Client
    public function clientEvents()
    {
        return $this->hasMany(Event::class, 'client_id');
    }
}
