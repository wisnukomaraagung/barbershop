<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'customer_id',
        'kapster_id',
        'layanan_id',
        'booking_date',
        'booking_time',
        'end_time',
        'original_price',
        'discount_amount',
        'total_price',
        'discount_applied',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'original_price' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_price' => 'decimal:2',
            'discount_applied' => 'boolean',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function kapster(): BelongsTo
    {
        return $this->belongsTo(Kapster::class);
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class);
    }

    public function keuangan(): HasOne
    {
        return $this->hasOne(Keuangan::class);
    }

    public function getFormattedTotalPriceAttribute(): string
    {
        return 'Rp '.number_format($this->total_price, 0, ',', '.');
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Menunggu Konfirmasi' => 'bg-amber-50 text-amber-700 border border-amber-200',
            'Terkonfirmasi' => 'bg-steel-50 text-steel-700 border border-steel-200',
            'Selesai' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
            'Dibatalkan' => 'bg-rose-50 text-rose-700 border border-rose-200',
            default => 'bg-slate-100 text-slate-700 border border-slate-200',
        };
    }
}
