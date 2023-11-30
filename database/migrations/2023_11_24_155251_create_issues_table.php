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
        // Schema::create('issues', function (Blueprint $table) {
        //     $table->id();
        //     $table->string('subject')->nullable();
        //     $table->text('issue')->nullable();
        //     $table->foreignIdFor(Profile::class)->nullable()->constrained()->nullOnDelete();
        //     $table->foreignIdFor(ConditionStatus::class)->nullable()->constrained()->nullOnDelete();
        //     $table->string('presented_letter')->nullable();
        //     $table->string('representative_letter')->nullable();
        //     $table->string('bod_resolution')->nullable();
        //     $table->timestamps();
        // });
        Schema::dropIfExists('issues');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('issues');
    }
};
