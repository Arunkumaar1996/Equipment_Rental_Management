<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->string('equipment_code')->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->foreignId('category_id')->constrained('equipment_categories')->cascadeOnDelete();
            $table->foreignId('sub_category_id')->nullable()->constrained('equipment_sub_categories')->nullOnDelete();
            $table->string('brand')->index();
            $table->string('model')->nullable();
            $table->unsignedSmallInteger('manufacturing_year')->nullable();
            $table->string('registration_number')->nullable()->index();
            $table->string('serial_number')->nullable()->index();
            $table->string('engine_number')->nullable();
            $table->string('chassis_number')->nullable();
            $table->longText('description')->nullable();
            $table->json('specifications')->nullable();
            $table->string('fuel_type')->default('Diesel'); // Diesel, Petrol, Electric, Hybrid, Manual
            $table->unsignedInteger('hp_power')->nullable()->index(); // Horsepower
            $table->string('capacity')->nullable(); // e.g. 500 Liters, 4.5 Tons
            $table->string('weight')->nullable(); // e.g. 2100 kg
            $table->decimal('meter_reading', 10, 2)->default(0.00); // Running Hours / KMs
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_price', 12, 2)->nullable();
            $table->decimal('current_value', 12, 2)->nullable();
            $table->string('owner_type')->default('platform'); // platform, customer_owned
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status')->default('available')->index(); // available, reserved, booked, on_rent, maintenance, service, damaged, unavailable, retired
            $table->string('current_location_name')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->unsignedInteger('maintenance_interval_days')->default(90);
            $table->unsignedInteger('maintenance_interval_hours')->default(250);
            $table->date('last_maintenance_date')->nullable();
            $table->date('next_maintenance_date')->nullable()->index();
            $table->date('last_service_date')->nullable();
            $table->date('next_service_date')->nullable()->index();
            $table->date('insurance_expiry')->nullable()->index();
            $table->date('registration_expiry')->nullable();
            $table->date('pollution_cert_expiry')->nullable();
            $table->boolean('is_verified')->default(true);
            $table->boolean('is_featured')->default(false)->index();
            $table->decimal('rating_avg', 3, 2)->default(5.00);
            $table->unsignedInteger('rating_count')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment');
    }
};
