<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipment_pricing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->constrained('equipment')->cascadeOnDelete();
            $table->decimal('hourly_rate', 10, 2)->nullable();
            $table->decimal('half_day_rate', 10, 2)->nullable(); // 4-5 hours
            $table->decimal('daily_rate', 10, 2)->nullable(); // Standard 8-10 hours / day
            $table->decimal('weekly_rate', 10, 2)->nullable();
            $table->decimal('monthly_rate', 10, 2)->nullable();
            $table->decimal('security_deposit', 10, 2)->default(0.00);
            $table->decimal('delivery_base_charge', 10, 2)->default(0.00);
            $table->decimal('delivery_per_km_charge', 10, 2)->default(0.00);
            $table->decimal('pickup_base_charge', 10, 2)->default(0.00);
            $table->decimal('extra_hour_charge', 10, 2)->default(0.00);
            $table->decimal('late_return_hourly_charge', 10, 2)->default(0.00);
            $table->decimal('operator_daily_charge', 10, 2)->default(0.00);
            $table->string('fuel_policy')->default('excluded'); // included, excluded, actuals
            $table->decimal('tax_percentage', 5, 2)->default(18.00);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment_pricing');
    }
};
