<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoyaltySetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'visit_interval',
        'discount_percentage',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'visit_interval' => 'integer',
            'discount_percentage' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate(
            ['is_active' => true],
            [
                'visit_interval' => 5,
                'discount_percentage' => 20.00,
                'is_active' => true,
            ]
        );
    }
}
