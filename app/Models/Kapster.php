<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kapster extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'foto',
        'spesialisasi',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function jadwalKapster(): HasMany
    {
        return $this->hasMany(JadwalKapster::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // Ambil jadwal untuk hari tertentu (0=Minggu, 1=Senin, ..., 6=Sabtu)
    public function jadwalHari(int $hari): ?JadwalKapster
    {
        return $this->jadwalKapster()->where('hari', $hari)->first();
    }
}
