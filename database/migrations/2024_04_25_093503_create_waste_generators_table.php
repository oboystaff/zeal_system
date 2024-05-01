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
        Schema::create('waste_generators', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('pickup_id');
            $table->string('waste_type_id');
            $table->string('container_number');
            $table->string('epa_waste_code');
            $table->string('hazard_class_id');
            $table->string('waste_received_kg_m3')->nullable();
            $table->string('waste_received_pcs')->nullable();
            $table->string('op_container_number');
            $table->string('op_waste_received_kg_m3')->nullable();
            $table->string('op_waste_received_pcs')->nullable();
            $table->string('handling_disposition_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waste_generators');
    }
};
