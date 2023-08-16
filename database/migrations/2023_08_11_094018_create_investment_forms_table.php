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
        Schema::create('investment_forms', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('investment_id');
            $table->foreign('investment_id')->references('id')->on('form_of_invests')->default(null);
            $table->unsignedBigInteger('profile_id');
            $table->foreign('profile_id')->references('id')->on('profiles');
            $table->unsignedBigInteger('status_id');
            $table->foreign('status_id')->references('id')->on('statuses');
            $table->string('local_investment')->nullable();
            $table->string('foreign_investment')->nullable();
            $table->string('meeting_number')->nullable();
            $table->string('meeting_date')->nullable();
            $table->text('remark')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investment_forms');
    }
};
