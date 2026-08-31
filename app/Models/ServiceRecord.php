<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'equipment_id',
        'service_type',
        'service_date',
        'meter_reading',
        'service_provider',
        'technician',
        'service_cost',
        'parts_replaced',
        'next_service_date',
        'next_service_meter',
        'notes',
        'document_path',
    ];

    protected function casts(): array
    {
        return [
            'service_date' => 'date',
            'next_service_date' => 'date',
            'meter_reading' => 'decimal:2',
            'next_service_meter' => 'decimal:2',
            'service_cost' => 'decimal:2',
            'parts_replaced' => 'array',
        ];
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }
}
