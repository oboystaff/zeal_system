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
        Schema::create('waste_disposal_treatments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('pickup_id');
            $table->string('location_type_id');
            $table->string('authorized_by')->nullable();
            $table->string('quantity_disposed')->nullable();
            $table->string('signature')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waste_disposal_treatments');
    }
};
