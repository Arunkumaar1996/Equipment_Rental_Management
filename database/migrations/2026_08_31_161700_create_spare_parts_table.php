<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spare_parts', function (Blueprint $table) {
            $table->id();
            $table->string('part_name');
            $table->string('part_code')->unique();
            $table->string('category')->default('general'); // filters, hydraulics, electrical, engine, tyres, lubricants
            $table->unsignedInteger('stock_quantity')->default(0);
            $table->unsignedInteger('min_stock_threshold')->default(5);
            $table->string('unit')->default('pcs'); // pcs, liters, sets, meters
            $table->decimal('purchase_price', 10, 2)->default(0.00);
            $table->decimal('selling_price', 10, 2)->default(0.00);
            $table->string('supplier_name')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spare_parts');
    }
};
