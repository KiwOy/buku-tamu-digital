<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    // Relationship dengan Admin (backward compatibility)
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    // Relationship dengan EO (creator)
    public function organizer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relationship dengan Client (owner)
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    // Relationship dengan Guests
    public function guests()
    {
        return $this->hasMany(Guest::class);
    }

    // Helper methods
    public function isActive(): bool
    {
        return $this->status === 'aktif';
    }

    // Accessors
    public function getTotalGuestsAttribute(): int
    {
        return $this->guests()->count();
    }

    public function getAttendedGuestsAttribute(): int
    {
        return $this->guests()->where('status_kehadiran', 'hadir')->count();
    }
}
