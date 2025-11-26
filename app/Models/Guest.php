<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'nama',
        'nomor_kontak',
        'alamat',
        'qr_code',
        'status_kehadiran',
        'waktu_scan',
    ];

    protected $casts = [
        'waktu_scan' => 'datetime',
    ];

    /**
     * Relationship dengan Event
     */
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    /**
     * Helper methods
     */
    public function hasAttended(): bool
    {
        return $this->status_kehadiran === 'hadir';
    }

    public function getStatusBadgeAttribute(): string
    {
        if ($this->hasAttended()) {
            return '<span class="badge bg-success">Hadir</span>';
        }
        return '<span class="badge bg-warning">Belum Hadir</span>';
    }
}
