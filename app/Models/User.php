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
        'role',  // 'admin', 'client', 'superadmin'
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * ✅ Cek apakah user adalah Admin/EO
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * ✅ Cek apakah user adalah Superadmin
     */
    public function isSuperadmin(): bool
    {
        return $this->role === 'superadmin';
    }

    /**
     * ✅ Cek apakah user adalah Client
     */
    public function isClient(): bool
    {
        return $this->role === 'client';
    }
}
