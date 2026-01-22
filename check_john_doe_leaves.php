<?php
require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;
use App\Models\LeaveRequest;

echo "==== DETAIL LEAVE REQUESTS JOHN DOE ====\n\n";

$john = User::where('name', 'John Doe')->first();

$leaves = LeaveRequest::where('user_id', $john->id)->get();

foreach ($leaves as $leave) {
    echo "Leave Request #" . $leave->id . "\n";
    echo "  Status: " . $leave->status . "\n";
    echo "  Type: " . $leave->type . "\n";
    echo "  Days: " . $leave->days_count . "\n";
    echo "  Date Range: " . $leave->start_date->format('Y-m-d') . " to " . $leave->end_date->format('Y-m-d') . "\n";
    echo "  Reason: " . $leave->reason . "\n";
    echo "  Created: " . $leave->created_at->format('Y-m-d H:i:s') . "\n";
    echo "\n";
}

echo "--- JOHN DOE QUOTA AFTER APPROVALS ---\n";
echo "leave_quota_used_this_month: " . $john->leave_quota_used_this_month . "\n";
echo "leave_balance: " . $john->leave_balance . "\n";
echo "last_leave_date: " . ($john->last_leave_date ? $john->last_leave_date->format('Y-m-d') : 'NULL') . "\n";
?>
