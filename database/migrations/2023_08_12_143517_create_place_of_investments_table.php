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
        Schema::create('place_of_investments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('profile_id')->nullable();
            $table->foreign('profile_id')->references('id')->on('profiles');
            $table->unsignedBigInteger('status_id')->nullable();
            $table->foreign('status_id')->references('id')->on('statuses');
            $table->unsignedBigInteger('region_id')->nullable();
            $table->foreign('region_id')->references('id')->on('regions');
            $table->unsignedBigInteger('district_id')->nullable();
            $table->foreign('district_id')->references('id')->on('districts');
            $table->unsignedBigInteger('township_id')->nullable();
            $table->foreign('township_id')->references('id')->on('townships');
            $table->string('village')->nullable();
            $table->unsignedBigInteger('industrial_zone_id')->nullable();
            $table->foreign('industrial_zone_id')->references('id')->on('businesszones');
            $table->string('investment_plot_number')->nullable();
            $table->string('myay_tai_number')->nullable();
            $table->string('investment_street_no')->nullable();
            $table->text('investment_street_name')->nullable();
            $table->string('meeting_number')->nullable();
            $table->string('meeting_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('place_of_investments');
    }
};
