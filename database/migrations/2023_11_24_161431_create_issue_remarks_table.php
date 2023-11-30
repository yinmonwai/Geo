<?php

use App\Models\ConditionStatus;
use App\Models\Issue;
use App\Models\Profile;
use App\Models\User;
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
        // Schema::create('issue_remarks', function (Blueprint $table) {
        //     $table->id();
        //     $table->foreignIdFor(User::class)->nullable()->constrained()->nullOnDelete();
        //     $table->foreignIdFor(ConditionStatus::class)->nullable()->constrained()->nullOnDelete();
        //     $table->foreignIdFor(Issue::class)->nullable()->constrained()->nullOnDelete();
        //     $table->foreignIdFor(Profile::class)->nullable()->constrained()->nullOnDelete();
        //     $table->text('remark')->nullable();
        //     $table->timestamps();
        // });
        Schema::dropIfExists('issue_remarks');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issue_remarks');
    }
};
