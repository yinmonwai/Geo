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
        Schema::create('appointed_labours', function (Blueprint $table) {
            $table->id();
            $table->string('image')->nullable();
            $table->unsignedBigInteger('honorific_id')->nullable();
            $table->foreign('honorific_id')->references('id')->on('honorifics');
            $table->string('name')->nullable();
            $table->string('rank')->nullable();
            $table->text('qualification')->nullable();
            $table->string('passport')->nullable();
            $table->string('phone')->nullable();
            $table->string('dateofbirth')->nullable();
            $table->string('formc')->nullable();
            $table->text('formcaddress')->nullable();
            $table->text('permanent_address')->nullable();
            $table->boolean('gender')->nullable();
            $table->unsignedBigInteger('labourtype_id')->nullable();
            $table->foreign('labourtype_id')->references('id')->on('labour_types');
            $table->unsignedBigInteger('profile_id')->nullable();
            $table->foreign('profile_id')->references('id')->on('profiles');
            $table->string('labour_card')->nullable();
            $table->string('mic_approve_letter')->nullable();
            $table->string('extract_form')->nullable();
            $table->text('relation')->nullable();
            $table->date('meeting_date')->nullable();
            $table->text('meeting_number')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointed_labours');
    }
};
