<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rental extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'rental_number',
        'booking_id',
        'equipment_id',
        'customer_id',
        'owner_id',
        'start_date',
        'end_date',
        'actual_return_date',
        'start_meter_reading',
        'end_meter_reading',
        'extra_hours_used',
        'status',
        'security_deposit_status',
        'security_deposit_refunded_amount',
        'handover_staff_id',
        'return_staff_id',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'actual_return_date' => 'datetime',
            'start_meter_reading' => 'decimal:2',
            'end_meter_reading' => 'decimal:2',
            'extra_hours_used' => 'decimal:2',
            'security_deposit_refunded_amount' => 'decimal:2',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class, 'equipment_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function handoverStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handover_staff_id');
    }

    public function returnStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'return_staff_id');
    }

    public function contract(): HasOne
    {
        return $this->hasOne(RentalContract::class, 'rental_id');
    }

    public function inspections(): HasMany
    {
        return $this->hasMany(RentalInspection::class, 'rental_id');
    }

    public function preInspection(): HasOne
    {
        return $this->hasOne(RentalInspection::class, 'rental_id')->where('inspection_type', 'pre_handover');
    }

    public function postInspection(): HasOne
    {
        return $this->hasOne(RentalInspection::class, 'rental_id')->where('inspection_type', 'post_return');
    }

    public function damageReports(): HasMany
    {
        return $this->hasMany(RentalDamageReport::class, 'rental_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'rental_id');
    }
}
