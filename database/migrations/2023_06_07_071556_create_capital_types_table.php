<?php

use App\Enums\ContributionTypeEnum;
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
        Schema::create('capital_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->enum('type', ContributionTypeEnum::cases());
            $table->foreignIdFor(Profile::class)->nullable()->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('capital_types');
    }
};
