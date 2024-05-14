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
        Schema::table('waste_generators', function (Blueprint $table) {
            $table->string('waste_received_unit')->after('waste_received_kg_m3');
            $table->string('op_waste_received_unit')->after('op_waste_received_kg_m3');
            $table->string('signature')->nullable()->after('handling_disposition_id');
            $table->renameColumn('waste_received_kg_m3', 'waste_received');
            $table->renameColumn('op_waste_received_kg_m3', 'op_waste_received');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('waste_generators', function (Blueprint $table) {
            $table->dropColumn('waste_received_unit');
            $table->dropColumn('op_waste_received_unit');
            $table->dropColumn('signature');
        });
    }
};
