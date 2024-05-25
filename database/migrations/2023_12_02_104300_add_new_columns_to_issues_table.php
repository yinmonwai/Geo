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
            $table->string('cover_letter')->nullable();
            $table->string('transfer_share_business')->nullable();
            $table->string('other_attachments')->nullable();
            $table->unsignedBigInteger('case_officer_id')->nullable();
            $table->foreign('case_officer_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('issues', function (Blueprint $table) {
            $table->dropColumn('cover_letter');
            $table->dropColumn('transfer_share_business');
            $table->dropColumn('other_attachments');
            $table->dropColumn('case_officer_id');
        });
    }
};
