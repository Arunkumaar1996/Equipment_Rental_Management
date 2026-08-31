<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RentalInspection extends Model
{
    use HasFactory;

    protected $fillable = [
        'rental_id',
        'inspection_type',
        'inspector_id',
        'engine_status',
        'tyres_status',
        'battery_status',
        'fuel_level_percentage',
        'hydraulic_status',
        'lights_status',
        'body_condition',
        'meter_reading',
        'checklist_data',
        'photos',
        'inspector_notes',
        'customer_signature',
        'inspector_signature',
        'customer_acknowledged',
        'inspection_date',
    ];

    protected function casts(): array
    {
        return [
            'fuel_level_percentage' => 'integer',
            'meter_reading' => 'decimal:2',
            'checklist_data' => 'array',
            'photos' => 'array',
            'customer_acknowledged' => 'boolean',
            'inspection_date' => 'datetime',
        ];
    }

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class);
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }
}
