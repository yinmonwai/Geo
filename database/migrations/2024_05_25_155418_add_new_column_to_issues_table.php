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
        Schema::table('issues', function (Blueprint $table) {
            $table->string('quarterly_report')->nullable();
            $table->string('annual_report')->nullable();
            $table->unsignedBigInteger('delete_by_id')->nullable();
            $table->foreign('delete_by_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('issues', function (Blueprint $table) {
            $table->dropColumn('delete_by_id');
            $table->dropColumn('quarterly_report');
            $table->dropColumn('annual_report');
        });
    }
};
