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
        'kode_booking',
        'customer_id',
        'kapster_id',
        'layanan_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'status',
        'harga_awal',
        'pakai_diskon',
        'diskon_persen',
        'diskon_nominal',
        'harga_akhir',
        'dikonfirmasi_at',
        'selesai_at',
        'dibatalkan_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'harga_awal' => 'integer',
            'pakai_diskon' => 'boolean',
            'diskon_persen' => 'decimal:2',
            'diskon_nominal' => 'integer',
            'harga_akhir' => 'integer',
            'dikonfirmasi_at' => 'datetime',
            'selesai_at' => 'datetime',
            'dibatalkan_at' => 'datetime',
        ];
    }

    // Relasi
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

    // Helpers
    // Status yang boleh menampilkan bukti reservasi
    public function bisaLihatBukti(): bool
    {
        return in_array($this->status, ['menunggu_konfirmasi', 'terkonfirmasi', 'selesai']);
    }

    public function getLabelStatusAttribute(): string
    {
        return match ($this->status) {
            'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
            'terkonfirmasi' => 'Terkonfirmasi',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function getBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'menunggu_konfirmasi' => 'badge-menunggu',
            'terkonfirmasi' => 'badge-terkonfirmasi',
            'selesai' => 'badge-selesai',
            'dibatalkan' => 'badge-dibatalkan',
            default => 'badge-menunggu',
        };
    }

    public function getHargaAkhirFormatAttribute(): string
    {
        return 'Rp '.number_format($this->harga_akhir, 0, ',', '.');
    }

    public function getHargaAwalFormatAttribute(): string
    {
        return 'Rp '.number_format($this->harga_awal, 0, ',', '.');
    }

    // Apakah bisa dibatalkan oleh pelanggan
    public function bisaDibatalkanPelanggan(): bool
    {
        return in_array($this->status, ['menunggu_konfirmasi', 'terkonfirmasi']);
    }

    // Apakah status final (tidak bisa diubah)
    public function isFinal(): bool
    {
        return in_array($this->status, ['selesai', 'dibatalkan']);
    }
}
