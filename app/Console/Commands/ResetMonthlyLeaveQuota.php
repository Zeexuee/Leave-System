<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class ResetMonthlyLeaveQuota extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'leave:reset-monthly-quota';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Reset leave_quota_used_this_month to 0 for all employees at the beginning of each month';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $affectedRows = User::query()->update([
                'leave_quota_used_this_month' => 0,
            ]);

            $this->info("✅ Successfully reset monthly leave quota for {$affectedRows} employees");
            
            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error("❌ Error resetting monthly leave quota: " . $e->getMessage());
            return self::FAILURE;
        }
    }
}
