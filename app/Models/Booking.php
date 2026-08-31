<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'booking_number',
        'customer_id',
        'equipment_id',
        'owner_id',
        'booking_source',
        'staff_created_id',
        'call_reference',
        'booking_date',
        'rental_start_date',
        'rental_end_date',
        'start_time',
        'end_time',
        'rental_duration_type',
        'is_drone_spraying',
        'crop_type',
        'field_acreage',
        'spray_chemical_type',
        'dgca_pilot_assigned',
        'acre_rate_applied',
        'duration_value',
        'base_rental_amount',
        'delivery_charge',
        'pickup_charge',
        'operator_charge',
        'security_deposit',
        'discount_amount',
        'tax_amount',
        'total_amount',
        'paid_amount',
        'balance_amount',
        'payment_status',
        'booking_status',
        'pickup_address',
        'delivery_address',
        'latitude',
        'longitude',
        'notes',
        'cancellation_reason',
        'approved_at',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'rental_start_date' => 'date',
            'rental_end_date' => 'date',
            'duration_value' => 'decimal:2',
            'base_rental_amount' => 'decimal:2',
            'delivery_charge' => 'decimal:2',
            'pickup_charge' => 'decimal:2',
            'operator_charge' => 'decimal:2',
            'security_deposit' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'balance_amount' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'approved_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class, 'equipment_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function staffCreated(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_created_id');
    }

    public function rental(): HasOne
    {
        return $this->hasOne(Rental::class, 'booking_id');
    }

    public function contract(): HasOne
    {
        return $this->hasOne(RentalContract::class, 'booking_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'booking_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'booking_id');
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class, 'booking_id');
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class, 'booking_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('booking_status', ['approved', 'confirmed', 'on_rent']);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->whereIn('booking_status', ['requested', 'pending_approval', 'payment_pending']);
    }
}
