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
        Schema::create('waste_receivers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('pickup_id');
            $table->string('location_type_id');
            $table->string('received_by');
            $table->string('accuracy_decleration')->nullable();
            $table->text('comments')->nullable();
            $table->string('signature')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waste_receivers');
    }
};
