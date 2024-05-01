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
        Schema::create('schedules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('schedule_id');
            $table->string('customer_id');
            $table->string('site_id');
            $table->string('schedule_date');
            $table->string('waste_type_id');
            $table->string('waste_quantity');
            $table->text('notes')->nullable();
            $table->string('assigned_vehicle')->nullable();
            $table->string('assigned_driver')->nullable();
            $table->string('status')->default('Pending');
            $table->string('created_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
