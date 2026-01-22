<?php
require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;
use App\Models\LeaveRequest;

echo "==== RESET JOHN DOE DATA ====\n\n";

$john = User::where('name', 'John Doe')->first();
if (!$john) {
    echo "✗ John Doe not found\n";
    exit;
}

echo "1. Current state:\n";
echo "   leave_quota_current_month: " . $john->leave_quota_current_month . "\n";
echo "   leave_quota_used_this_month: " . $john->leave_quota_used_this_month . "\n";
echo "   leave_balance: " . $john->leave_balance . "\n";
echo "   last_leave_date: " . ($john->last_leave_date ? $john->last_leave_date->format('Y-m-d') : 'NULL') . "\n\n";

echo "2. Leave requests:\n";
$leaves = LeaveRequest::where('user_id', $john->id)->get();
echo "   Total: " . $leaves->count() . " requests\n\n";

echo "3. Deleting all leave requests...\n";
LeaveRequest::where('user_id', $john->id)->delete();
echo "   ✓ All leave requests deleted\n\n";

echo "4. Resetting user data to default...\n";
$john->update([
    'leave_quota_current_month' => 1,
    'leave_quota_used_this_month' => 0,
    'leave_balance' => 12,
    'last_leave_date' => NULL,
]);
echo "   ✓ User data reset\n\n";

$john->refresh();
echo "5. New state:\n";
echo "   leave_quota_current_month: " . $john->leave_quota_current_month . "\n";
echo "   leave_quota_used_this_month: " . $john->leave_quota_used_this_month . "\n";
echo "   leave_balance: " . $john->leave_balance . "\n";
echo "   last_leave_date: " . ($john->last_leave_date ? $john->last_leave_date->format('Y-m-d') : 'NULL') . "\n\n";

echo "✅ RESET COMPLETE!\n";
?>
