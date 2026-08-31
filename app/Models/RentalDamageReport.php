<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RentalDamageReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'rental_id',
        'equipment_id',
        'customer_id',
        'reported_by',
        'damage_type',
        'severity',
        'description',
        'photos',
        'estimated_repair_cost',
        'actual_repair_cost',
        'customer_liability_amount',
        'insurance_claim_amount',
        'status',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'photos' => 'array',
            'estimated_repair_cost' => 'decimal:2',
            'actual_repair_cost' => 'decimal:2',
            'customer_liability_amount' => 'decimal:2',
            'insurance_claim_amount' => 'decimal:2',
        ];
    }

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class);
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
}
