<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalKapster extends Model
{
    use HasFactory;

    protected $table = 'jadwal_kapster';

    protected $fillable = [
        'kapster_id',
        'hari',      // 0=Minggu, 1=Senin, 2=Selasa, 3=Rabu, 4=Kamis, 5=Jumat, 6=Sabtu
        'jam_mulai',
        'jam_selesai',
        'aktif',     // false = libur
    ];

    protected function casts(): array
    {
        return [
            'hari' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    public function kapster(): BelongsTo
    {
        return $this->belongsTo(Kapster::class);
    }

    public static function namaHari(int $hari): string
    {
        return match ($hari) {
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            default => '?',
        };
    }
}
