<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            $table->decimal('spray_tank_capacity_liters', 8, 2)->nullable()->after('capacity');
            $table->decimal('spray_width_meters', 8, 2)->nullable()->after('spray_tank_capacity_liters');
            $table->decimal('spray_rate_acres_per_hour', 8, 2)->nullable()->after('spray_width_meters');
            $table->string('nozzle_type')->nullable()->after('spray_rate_acres_per_hour'); // e.g. Dual Atomized Centrifugal
            $table->boolean('radar_obstacle_avoidance')->default(false)->after('nozzle_type');
            $table->boolean('is_drone')->default(false)->after('radar_obstacle_avoidance');
        });

        Schema::table('equipment_pricing', function (Blueprint $table) {
            $table->decimal('per_acre_rate', 10, 2)->nullable()->after('hourly_rate');
            $table->decimal('pilot_charge_per_acre', 10, 2)->nullable()->after('operator_daily_charge');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->boolean('is_drone_spraying')->default(false)->after('rental_duration_type');
            $table->string('crop_type')->nullable()->after('is_drone_spraying'); // e.g. Paddy, Sugarcane, Cotton, Maize, Wheat
            $table->decimal('field_acreage', 8, 2)->nullable()->after('crop_type'); // e.g. 15.5 Acres
            $table->string('spray_chemical_type')->nullable()->after('field_acreage'); // e.g. Nano Urea Fertilizer, Pesticide, Fungicide
            $table->boolean('dgca_pilot_assigned')->default(false)->after('spray_chemical_type');
            $table->decimal('acre_rate_applied', 10, 2)->nullable()->after('dgca_pilot_assigned');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            $table->dropColumn([
                'spray_tank_capacity_liters',
                'spray_width_meters',
                'spray_rate_acres_per_hour',
                'nozzle_type',
                'radar_obstacle_avoidance',
                'is_drone',
            ]);
        });

        Schema::table('equipment_pricing', function (Blueprint $table) {
            $table->dropColumn([
                'per_acre_rate',
                'pilot_charge_per_acre',
            ]);
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'is_drone_spraying',
                'crop_type',
                'field_acreage',
                'spray_chemical_type',
                'dgca_pilot_assigned',
                'acre_rate_applied',
            ]);
        });
    }
};
