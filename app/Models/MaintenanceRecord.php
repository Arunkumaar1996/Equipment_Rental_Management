<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaintenanceRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'equipment_id',
        'maintenance_type',
        'maintenance_date',
        'meter_reading',
        'reason',
        'description',
        'parts_used',
        'labour_cost',
        'parts_cost',
        'total_cost',
        'vendor_name',
        'technician_name',
        'next_maintenance_date',
        'next_maintenance_meter',
        'status',
        'remarks',
        'document_path',
    ];

    protected function casts(): array
    {
        return [
            'maintenance_date' => 'date',
            'next_maintenance_date' => 'date',
            'meter_reading' => 'decimal:2',
            'next_maintenance_meter' => 'decimal:2',
            'labour_cost' => 'decimal:2',
            'parts_cost' => 'decimal:2',
            'total_cost' => 'decimal:2',
            'parts_used' => 'array',
        ];
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    public function sparePartTransactions(): HasMany
    {
        return $this->hasMany(SparePartTransaction::class, 'maintenance_id');
    }
}
