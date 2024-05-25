<?php

use App\Models\ConditionStatus;
use App\Models\Profile;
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
        Schema::create('hard_delete_issue_histories', function (Blueprint $table) {
            $table->id();
            $table->string('subject')->nullable();
            $table->text('issue')->nullable();
            $table->foreignIdFor(Profile::class)->nullable()->constrained()->nullOnDelete();
            $table->foreignIdFor(ConditionStatus::class)->nullable()->constrained()->nullOnDelete();
            $table->unsignedBigInteger('case_officer_id')->nullable();
            $table->foreign('case_officer_id')->references('id')->on('users');
            $table->unsignedBigInteger('delete_by_id')->nullable();
            $table->foreign('delete_by_id')->references('id')->on('users');
            $table->string('quarterly_report')->nullable();
            $table->string('annual_report')->nullable();
            $table->string('presented_letter')->nullable();
            $table->string('representative_letter')->nullable();
            $table->string('bod_resolution')->nullable();
            $table->string('cover_letter')->nullable();
            $table->string('transfer_share_business')->nullable();
            $table->string('other_attachments')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hard_delete_issue_histories');
    }
};
