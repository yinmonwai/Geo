<?php

use App\Models\BudgetPeriod;
use App\Models\CapitalType;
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
        Schema::create('capitals', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(CapitalType::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Profile::class)->constrained();
            $table->boolean('is_proposal')->default(false);
            $table->foreignIdFor(BudgetPeriod::class)->nullable()->constrained()->cascadeOnDelete();
            $table->decimal('amount', 12, 4)->default(0);
            $table->decimal('amount_mmk', 12, 4)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('capitals');
    }
};
