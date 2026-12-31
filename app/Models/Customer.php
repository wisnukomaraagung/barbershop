<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'no_hp',
        'total_kunjungan',
        'progres_kunjungan',
        'loyalty_stamps',
        'loyalty_claimed_milestones',
    ];

    protected function casts(): array
    {
        return [
            'total_kunjungan' => 'integer',
            'progres_kunjungan' => 'integer',
            'loyalty_stamps' => 'integer',
            'loyalty_claimed_milestones' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // Apakah pelanggan eligible diskon sesuai loyalty settings
    public function isEligibleDiskon(?LoyaltySetting $setting = null): bool
    {
        $setting ??= LoyaltySetting::getSetting();
        $kelipatan = max(1, $setting->kelipatan_kunjungan);

        if ($this->progres_kunjungan < $kelipatan) {
            return false;
        }

        // Gunakan nilai eager-loaded bila tersedia agar terhindar dari N+1
        if (array_key_exists('has_active_discounted_booking', $this->attributes)) {
            return ! (bool) $this->attributes['has_active_discounted_booking'];
        }

        // Tidak boleh punya reservasi aktif yang sudah memakai diskon
        $aktifBerdiskon = $this->bookings()
            ->whereIn('status', ['menunggu_konfirmasi', 'terkonfirmasi'])
            ->where('pakai_diskon', true)
            ->exists();

        return ! $aktifBerdiskon;
    }
}
