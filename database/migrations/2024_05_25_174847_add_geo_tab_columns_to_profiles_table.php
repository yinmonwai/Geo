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
        Schema::table('profiles', function (Blueprint $table) {
            $table->string('quarterly_report')->nullable();
            $table->string('annual_report')->nullable();
            $table->string('land_lease_contract_stamp_attach')->nullable();
            $table->string('land_lease_contract_register_attach')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn('quarterly_report');
            $table->dropColumn('annual_report');
            $table->dropColumn('land_lease_contract_stamp_attach');
            $table->dropColumn('land_lease_contract_register_attach');
        });
    }
};
