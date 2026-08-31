<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->constrained('equipment')->cascadeOnDelete();
            $table->string('service_type'); // routine_service, oil_change, hydraulic_overhaul, tyre_replacement, major_overhaul
            $table->date('service_date');
            $table->decimal('meter_reading', 10, 2)->default(0.00);
            $table->string('service_provider')->nullable();
            $table->string('technician')->nullable();
            $table->decimal('service_cost', 10, 2)->default(0.00);
            $table->json('parts_replaced')->nullable();
            $table->date('next_service_date')->nullable()->index();
            $table->decimal('next_service_meter', 10, 2)->nullable();
            $table->text('notes')->nullable();
            $table->string('document_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_records');
    }
};
