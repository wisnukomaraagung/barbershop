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

    // Konsep diskon lama sudah diganti dengan kartu loyalitas 8 cap.
    public function isEligibleDiskon(): bool
    {
        return false;
    }
}
