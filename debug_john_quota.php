<?php
require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;
use App\Models\LeaveRequest;

echo "==== DETAIL LEAVE REQUESTS JOHN DOE ====\n\n";

$john = User::where('name', 'John Doe')->first();

echo "Employee: " . $john->name . "\n";
echo "Email: " . $john->email . "\n";
echo "leave_balance: " . $john->leave_balance . "\n\n";

$leaves = LeaveRequest::where('user_id', $john->id)->orderBy('id', 'desc')->get();

echo "--- ALL LEAVE REQUESTS ---\n";
foreach ($leaves as $leave) {
    echo "\nLeave #" . $leave->id . "\n";
    echo "  Status: " . $leave->status . "\n";
    echo "  Type: " . $leave->type . "\n";
    echo "  Days: " . $leave->days_count . "\n";
    echo "  Dates: " . $leave->start_date->format('Y-m-d') . " to " . $leave->end_date->format('Y-m-d') . "\n";
    echo "  Reason: " . $leave->reason . "\n";
    
    // Identify request type
    if ($leave->status === 'pending') {
        echo "  Type Request: MONTHLY (status=pending)\n";
    } elseif ($leave->status === 'pending_admin') {
        echo "  Type Request: ADDITIONAL (status=pending_admin)\n";
    } elseif ($leave->status === 'terjadwal') {
        echo "  Type Request: APPROVED\n";
    }
}

echo "\n--- QUOTA STATUS ---\n";
echo "leave_quota_current_month: " . $john->leave_quota_current_month . "\n";
echo "leave_quota_used_this_month: " . $john->leave_quota_used_this_month . "\n";
echo "Remaining monthly: " . ($john->leave_quota_current_month - $john->leave_quota_used_this_month) . "\n";
echo "leave_balance (annual): " . $john->leave_balance . "\n";
echo "last_leave_date: " . ($john->last_leave_date ? $john->last_leave_date->format('Y-m-d') : 'NULL') . "\n";
?>
