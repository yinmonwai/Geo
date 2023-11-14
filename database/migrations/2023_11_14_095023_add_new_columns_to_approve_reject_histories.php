<?php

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
        Schema::table('approve_reject_histories', function (Blueprint $table) {
            $table->string('company_name')->nullable();
            $table->string('company_reg_no')->nullable();
            $table->string('permit_no')->nullable();
            $table->date('permit_date')->nullable();
            $table->foreignIdFor(User::class)->nullable()->constrained()->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('approve_reject_histories', function (Blueprint $table) {
            $table->dropColumn('company_name');
            $table->dropColumn('company_reg_no');
            $table->dropColumn('permit_no');
            $table->dropColumn('permit_date');
            $table->dropConstrainedForeignIdFor(User::class);
        });
    }
};
