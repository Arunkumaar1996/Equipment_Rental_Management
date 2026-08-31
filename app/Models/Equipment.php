<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Equipment extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'equipment';

    protected $fillable = [
        'equipment_code',
        'name',
        'slug',
        'category_id',
        'sub_category_id',
        'brand',
        'model',
        'manufacturing_year',
        'registration_number',
        'serial_number',
        'engine_number',
        'chassis_number',
        'description',
        'specifications',
        'fuel_type',
        'hp_power',
        'capacity',
        'spray_tank_capacity_liters',
        'spray_width_meters',
        'spray_rate_acres_per_hour',
        'nozzle_type',
        'radar_obstacle_avoidance',
        'is_drone',
        'weight',
        'meter_reading',
        'purchase_date',
        'purchase_price',
        'current_value',
        'owner_type',
        'owner_id',
        'status',
        'current_location_name',
        'latitude',
        'longitude',
        'maintenance_interval_days',
        'maintenance_interval_hours',
        'last_maintenance_date',
        'next_maintenance_date',
        'last_service_date',
        'next_service_date',
        'insurance_expiry',
        'registration_expiry',
        'pollution_cert_expiry',
        'is_verified',
        'is_featured',
        'rating_avg',
        'rating_count',
    ];

    protected function casts(): array
    {
        return [
            'specifications' => 'array',
            'manufacturing_year' => 'integer',
            'hp_power' => 'integer',
            'spray_tank_capacity_liters' => 'decimal:2',
            'spray_width_meters' => 'decimal:2',
            'spray_rate_acres_per_hour' => 'decimal:2',
            'radar_obstacle_avoidance' => 'boolean',
            'is_drone' => 'boolean',
            'meter_reading' => 'decimal:2',
            'purchase_price' => 'decimal:2',
            'current_value' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'rating_avg' => 'decimal:2',
            'rating_count' => 'integer',
            'is_verified' => 'boolean',
            'is_featured' => 'boolean',
            'purchase_date' => 'date',
            'last_maintenance_date' => 'date',
            'next_maintenance_date' => 'date',
            'last_service_date' => 'date',
            'next_service_date' => 'date',
            'insurance_expiry' => 'date',
            'registration_expiry' => 'date',
            'pollution_cert_expiry' => 'date',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(EquipmentCategory::class, 'category_id');
    }

    public function subCategory(): BelongsTo
    {
        return $this->belongsTo(EquipmentSubCategory::class, 'sub_category_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(EquipmentImage::class, 'equipment_id')->orderBy('sort_order');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(EquipmentImage::class, 'equipment_id')->where('is_primary', true);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(EquipmentDocument::class, 'equipment_id');
    }

    public function pricing(): HasOne
    {
        return $this->hasOne(EquipmentPricing::class, 'equipment_id')->where('is_active', true);
    }

    public function ownerships(): HasMany
    {
        return $this->hasMany(EquipmentOwnership::class, 'equipment_id');
    }

    public function locationHistories(): HasMany
    {
        return $this->hasMany(EquipmentLocationHistory::class, 'equipment_id')->latest('recorded_at');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'equipment_id');
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class, 'equipment_id');
    }

    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class, 'equipment_id')->latest('maintenance_date');
    }

    public function serviceRecords(): HasMany
    {
        return $this->hasMany(ServiceRecord::class, 'equipment_id')->latest('service_date');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'equipment_id')->where('is_approved', true)->latest();
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'equipment_id');
    }

    // Scopes
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', 'available')->where('is_verified', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeVerified(Builder $query): Builder
    {
        return $query->where('is_verified', true);
    }

    // Get Primary Image URL or Default Fallback
    public function getImageUrlAttribute(): string
    {
        $primary = $this->images->where('is_primary', true)->first() ?? $this->images->first();
        if ($primary && file_exists(public_path($primary->image_path))) {
            return asset($primary->image_path);
        }
        if ($primary && str_starts_with($primary->image_path, 'http')) {
            return $primary->image_path;
        }
        return 'https://images.unsplash.com/photo-1592982537447-7440770cbfc9?w=800&auto=format&fit=crop&q=80';
    }
}
