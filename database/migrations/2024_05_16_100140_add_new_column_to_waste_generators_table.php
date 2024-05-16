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
        Schema::table('waste_transporters', function (Blueprint $table) {
            $table->string('transporter_id')->after('driver_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('waste_transporters', function (Blueprint $table) {
            $table->dropColumn('transporter_id');
        });
    }
};
