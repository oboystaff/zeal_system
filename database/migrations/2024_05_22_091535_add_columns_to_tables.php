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
        Schema::table('handling_dispositions', function (Blueprint $table) {
            $table->string('created_by')->after('name')->nullable();
        });

        Schema::table('location_types', function (Blueprint $table) {
            $table->string('created_by')->after('name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('handling_dispositions', function (Blueprint $table) {
            $table->dropColumn('created_by');
        });

        Schema::table('location_types', function (Blueprint $table) {
            $table->dropColumn('created_by');
        });
    }
};
