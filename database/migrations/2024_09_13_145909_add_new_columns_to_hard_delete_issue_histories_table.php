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
        Schema::table('hard_delete_issue_histories', function (Blueprint $table) {
            $table->unsignedBigInteger('assign_by_id')->nullable();
            $table->foreign('assign_by_id')->references('id')->on('users');
            $table->unsignedBigInteger('last_submitted_admin_id')->nullable();
            $table->foreign('last_submitted_admin_id')->references('id')->on('users');
            $table->unsignedBigInteger('submitted_admin_id')->nullable();
            $table->foreign('submitted_admin_id')->references('id')->on('users');
            $table->unsignedBigInteger('sent_back_admin_id')->nullable();
            $table->foreign('sent_back_admin_id')->references('id')->on('users');
            $table->unsignedBigInteger('reapply_admin_id')->nullable();
            $table->foreign('reapply_admin_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hard_delete_issue_histories', function (Blueprint $table) {
            $table->dropForeign(['last_submitted_admin_id']);
            $table->dropColumn('last_submitted_admin_id');
            $table->dropForeign(['submitted_admin_id']);
            $table->dropColumn('submitted_admin_id');
            $table->dropForeign(['assign_by_id']);
            $table->dropColumn('assign_by_id');
            $table->dropForeign(['sent_back_admin_id']);
            $table->dropColumn('sent_back_admin_id');
            $table->dropForeign(['reapply_admin_id']);
            $table->dropColumn('reapply_admin_id');
        });
    }
};
