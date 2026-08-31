<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained('rentals')->cascadeOnDelete();
            $table->string('inspection_type')->index(); // pre_handover, post_return
            $table->foreignId('inspector_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('engine_status')->default('good');
            $table->string('tyres_status')->default('good');
            $table->string('battery_status')->default('good');
            $table->unsignedTinyInteger('fuel_level_percentage')->default(100);
            $table->string('hydraulic_status')->default('good');
            $table->string('lights_status')->default('working');
            $table->string('body_condition')->default('clean_no_damage');
            $table->decimal('meter_reading', 10, 2)->default(0.00);
            $table->json('checklist_data')->nullable();
            $table->json('photos')->nullable();
            $table->text('inspector_notes')->nullable();
            $table->longText('customer_signature')->nullable();
            $table->longText('inspector_signature')->nullable();
            $table->boolean('customer_acknowledged')->default(true);
            $table->dateTime('inspection_date')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_inspections');
    }
};
