<?php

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
        Schema::create('raws', function (Blueprint $table) {
            $table->id();
            $table->string('raw_attach')->nullable();
            $table->foreignIdFor(Profile::class)->nullable()->constrained()->nullOnDelete();
            $table->unsignedBigInteger('raw_status_id')->nullable();
            $table->foreign('raw_status_id')->references('id')->on('statuses')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('raws');
    }
};
