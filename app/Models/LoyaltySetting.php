<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class LoyaltySetting extends Model
{
    use HasFactory;

    private const CACHE_KEY = 'loyalty_setting.attributes';

    protected $fillable = [
        'kelipatan_kunjungan',
        'persen_diskon',
    ];

    protected function casts(): array
    {
        return [
            'kelipatan_kunjungan' => 'integer',
            'persen_diskon' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * Ambil satu-satunya setting loyalty dengan cache array (aman untuk unserialize).
     */
    public static function getSetting(): self
    {
        $cached = Cache::get(self::CACHE_KEY);

        if (is_array($cached) && isset($cached['id'], $cached['kelipatan_kunjungan'], $cached['persen_diskon'])) {
            $setting = new self;
            $setting->setRawAttributes($cached, true);
            $setting->exists = true;

            return $setting;
        }

        $setting = static::firstOrCreate([], [
            'kelipatan_kunjungan' => config('barbershop.loyalty_default_interval', 5),
            'persen_diskon' => config('barbershop.loyalty_default_persen', 20),
        ]);

        Cache::put(self::CACHE_KEY, $setting->getAttributes(), 300);

        return $setting;
    }
}
