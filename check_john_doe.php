<?php
require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;
use App\Models\LeaveRequest;

echo "==== CHECK DATA JOHN DOE ====\n\n";

// Find John Doe
$john = User::where('name', 'John Doe')->first();
if (!$john) {
    echo "✗ John Doe not found in database\n";
    echo "\nAvailable users:\n";
    $users = User::all();
    foreach ($users as $user) {
        echo "  - {$user->name} ({$user->email})\n";
    }
    exit;
}

echo "Employee: " . $john->name . "\n";
echo "Email: " . $john->email . "\n";
echo "ID: " . $john->id . "\n";
echo "\n--- CURRENT QUOTA ---\n";
echo "leave_quota_current_month: " . $john->leave_quota_current_month . "\n";
echo "leave_quota_used_this_month: " . $john->leave_quota_used_this_month . "\n";
echo "Remaining: " . ($john->leave_quota_current_month - $john->leave_quota_used_this_month) . " days\n";
echo "leave_balance: " . $john->leave_balance . " days\n";
echo "last_leave_date: " . ($john->last_leave_date ? $john->last_leave_date->format('Y-m-d') : 'NULL') . "\n";

echo "\n--- PENDING LEAVE REQUESTS ---\n";
$pendingLeaves = LeaveRequest::where('user_id', $john->id)
    ->whereIn('status', ['pending', 'pending_admin'])
    ->get();

if ($pendingLeaves->count() === 0) {
    echo "No pending leave requests\n";
} else {
    foreach ($pendingLeaves as $leave) {
        echo "\nLeave Request #" . $leave->id . "\n";
        echo "  Type: " . $leave->type . "\n";
        echo "  Status: " . $leave->status . "\n";
        echo "  Start: " . $leave->start_date->format('Y-m-d') . "\n";
        echo "  End: " . $leave->end_date->format('Y-m-d') . "\n";
        echo "  Days: " . $leave->days_count . "\n";
        echo "  Reason: " . $leave->reason . "\n";
    }
}

echo "\n--- ALL LEAVE REQUESTS ---\n";
$allLeaves = LeaveRequest::where('user_id', $john->id)->get();
echo "Total: " . $allLeaves->count() . " requests\n";
foreach ($allLeaves as $leave) {
    echo "  #" . $leave->id . " - " . $leave->status . " - " . $leave->days_count . " days\n";
}

echo "\n✓ Data loaded successfully\n";
?>
