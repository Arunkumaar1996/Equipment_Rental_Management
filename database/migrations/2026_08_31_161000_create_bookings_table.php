<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_number')->unique();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('equipment_id')->constrained('equipment')->cascadeOnDelete();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('booking_source')->default('web'); // web, mobile, phone_call
            $table->foreignId('staff_created_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('call_reference')->nullable();
            $table->date('booking_date');
            $table->date('rental_start_date')->index();
            $table->date('rental_end_date')->index();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('rental_duration_type')->default('daily'); // hourly, half_day, daily, weekly, monthly
            $table->decimal('duration_value', 8, 2)->default(1.00);
            $table->decimal('base_rental_amount', 12, 2)->default(0.00);
            $table->decimal('delivery_charge', 10, 2)->default(0.00);
            $table->decimal('pickup_charge', 10, 2)->default(0.00);
            $table->decimal('operator_charge', 10, 2)->default(0.00);
            $table->decimal('security_deposit', 10, 2)->default(0.00);
            $table->decimal('discount_amount', 10, 2)->default(0.00);
            $table->decimal('tax_amount', 10, 2)->default(0.00);
            $table->decimal('total_amount', 12, 2)->default(0.00);
            $table->decimal('paid_amount', 12, 2)->default(0.00);
            $table->decimal('balance_amount', 12, 2)->default(0.00);
            $table->string('payment_status')->default('pending')->index(); // pending, partially_paid, paid, refunded
            $table->string('booking_status')->default('requested')->index(); // requested, approved, rejected, confirmed, on_rent, completed, cancelled
            $table->text('pickup_address')->nullable();
            $table->text('delivery_address')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('notes')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
