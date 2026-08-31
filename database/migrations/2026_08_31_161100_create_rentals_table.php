<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->string('rental_number')->unique();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('equipment_id')->constrained('equipment')->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('start_date')->index();
            $table->dateTime('end_date')->index();
            $table->dateTime('actual_return_date')->nullable();
            $table->decimal('start_meter_reading', 10, 2)->default(0.00);
            $table->decimal('end_meter_reading', 10, 2)->nullable();
            $table->decimal('extra_hours_used', 6, 2)->default(0.00);
            $table->string('status')->default('active')->index(); // active, returned, overdue, closed
            $table->string('security_deposit_status')->default('held'); // held, refunded, partially_forfeited, forfeited
            $table->decimal('security_deposit_refunded_amount', 10, 2)->default(0.00);
            $table->foreignId('handover_staff_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('return_staff_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('remarks')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
