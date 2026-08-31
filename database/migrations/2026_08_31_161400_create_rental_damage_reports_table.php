<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_damage_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained('rentals')->cascadeOnDelete();
            $table->foreignId('equipment_id')->constrained('equipment')->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('reported_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('damage_type');
            $table->string('severity')->default('minor'); // minor, moderate, severe, total_loss
            $table->text('description');
            $table->json('photos')->nullable();
            $table->decimal('estimated_repair_cost', 10, 2)->default(0.00);
            $table->decimal('actual_repair_cost', 10, 2)->nullable();
            $table->decimal('customer_liability_amount', 10, 2)->default(0.00);
            $table->decimal('insurance_claim_amount', 10, 2)->default(0.00);
            $table->string('status')->default('reported')->index(); // reported, cost_approved, deducted_from_deposit, paid, waived
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_damage_reports');
    }
};
