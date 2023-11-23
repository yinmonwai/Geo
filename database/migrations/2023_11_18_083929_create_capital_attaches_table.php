<?php

use App\Models\BudgetPeriod;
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
        Schema::create('capital_attaches', function (Blueprint $table) {
            $table->id();
            $table->string('attach')->nullable();
            $table->foreignIdFor(BudgetPeriod::class)->nullable()->constrained()->nullOnDelete();
            $table->foreignIdFor(Profile::class)->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('capital_attaches');
    }
};
