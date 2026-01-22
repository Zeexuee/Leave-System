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
        Schema::table('users', function (Blueprint $table) {
            // Add monthly leave quota - each month resets to 1 day
            if (!Schema::hasColumn('users', 'leave_quota_current_month')) {
                $table->integer('leave_quota_current_month')->default(1)->comment('Leave quota for current month (always 1)');
            }
            if (!Schema::hasColumn('users', 'leave_quota_used_this_month')) {
                $table->integer('leave_quota_used_this_month')->default(0)->comment('Days of leave used in current month');
            }
            if (!Schema::hasColumn('users', 'last_leave_date')) {
                $table->date('last_leave_date')->nullable()->comment('Last date leave was taken');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'leave_quota_current_month')) {
                $table->dropColumn('leave_quota_current_month');
            }
            if (Schema::hasColumn('users', 'leave_quota_used_this_month')) {
                $table->dropColumn('leave_quota_used_this_month');
            }
            if (Schema::hasColumn('users', 'last_leave_date')) {
                $table->dropColumn('last_leave_date');
            }
        });
    }
};
