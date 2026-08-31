<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->constrained('equipment')->cascadeOnDelete();
            $table->string('maintenance_type')->default('preventive'); // preventive, breakdown, emergency, general, seasonal
            $table->date('maintenance_date');
            $table->decimal('meter_reading', 10, 2)->default(0.00);
            $table->string('reason')->nullable();
            $table->text('description')->nullable();
            $table->json('parts_used')->nullable();
            $table->decimal('labour_cost', 10, 2)->default(0.00);
            $table->decimal('parts_cost', 10, 2)->default(0.00);
            $table->decimal('total_cost', 10, 2)->default(0.00);
            $table->string('vendor_name')->nullable();
            $table->string('technician_name')->nullable();
            $table->date('next_maintenance_date')->nullable()->index();
            $table->decimal('next_maintenance_meter', 10, 2)->nullable();
            $table->string('status')->default('completed')->index(); // scheduled, in_progress, completed, cancelled
            $table->text('remarks')->nullable();
            $table->string('document_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_records');
    }
};
