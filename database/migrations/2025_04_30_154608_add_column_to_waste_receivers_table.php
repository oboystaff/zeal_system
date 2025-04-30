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
        Schema::table('waste_receivers', function (Blueprint $table) {
            $table->string('waste_type_id')->after('pickup_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('waste_receivers', function (Blueprint $table) {
            $table->dropColumn('waste_type_id');
        });
    }
};
