<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquipmentPricing extends Model
{
    use HasFactory;

    protected $table = 'equipment_pricing';

    protected $fillable = [
        'equipment_id',
        'hourly_rate',
        'per_acre_rate',
        'half_day_rate',
        'daily_rate',
        'weekly_rate',
        'monthly_rate',
        'security_deposit',
        'delivery_base_charge',
        'delivery_per_km_charge',
        'pickup_base_charge',
        'extra_hour_charge',
        'late_return_hourly_charge',
        'operator_daily_charge',
        'pilot_charge_per_acre',
        'fuel_policy',
        'tax_percentage',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'hourly_rate' => 'decimal:2',
            'per_acre_rate' => 'decimal:2',
            'half_day_rate' => 'decimal:2',
            'daily_rate' => 'decimal:2',
            'weekly_rate' => 'decimal:2',
            'monthly_rate' => 'decimal:2',
            'security_deposit' => 'decimal:2',
            'delivery_base_charge' => 'decimal:2',
            'delivery_per_km_charge' => 'decimal:2',
            'pickup_base_charge' => 'decimal:2',
            'extra_hour_charge' => 'decimal:2',
            'late_return_hourly_charge' => 'decimal:2',
            'operator_daily_charge' => 'decimal:2',
            'pilot_charge_per_acre' => 'decimal:2',
            'tax_percentage' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }
}
