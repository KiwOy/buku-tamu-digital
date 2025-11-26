<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'nama_event',
        'deskripsi',
        'lokasi',
        'waktu_mulai',
        'waktu_selesai',
        'status',
    ];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    /**
     * Relationship dengan Admin (Event Organizer)
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    /**
     * Relationship dengan Guests
     */
    public function guests()
    {
        return $this->hasMany(Guest::class, 'event_id');
    }

    /**
     * Helper methods
     */
    public function isActive(): bool
    {
        return $this->status === 'aktif';
    }

    /**
     * Accessors
     */
    public function getTotalGuestsAttribute(): int
    {
        return $this->guests()->count();
    }

    public function getAttendedGuestsAttribute(): int
    {
        return $this->guests()->where('status_kehadiran', 'hadir')->count();
    }
}
