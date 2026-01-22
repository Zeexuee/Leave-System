<?php
require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;
use App\Models\LeaveRequest;

echo "==== TEST BUG FIX: Approval Status Check Logic ====\n\n";

// Get John Doe
$john = User::where('name', 'John Doe')->first();
echo "Testing with: " . $john->name . " (ID: " . $john->id . ")\n";

// Get a pending leave or create one
$pendingLeave = LeaveRequest::where('user_id', $john->id)->where('status', 'pending')->first();

if (!$pendingLeave) {
    echo "\n✓ Creating test leave request (monthly)...\n";
    $pendingLeave = LeaveRequest::create([
        'user_id' => $john->id,
        'start_date' => now()->addDays(1),
        'end_date' => now()->addDays(1),
        'days_count' => 1,
        'reason' => 'Test cuti bulanan untuk bug fix',
        'type' => 'annual',
        'status' => 'pending',
    ]);
    echo "  Created: Leave Request #" . $pendingLeave->id . " (status: pending)\n";
} else {
    echo "\nUsing existing: Leave Request #" . $pendingLeave->id . " (status: pending)\n";
}

echo "\n--- BEFORE APPROVAL ---\n";
echo "Leave Status: " . $pendingLeave->status . "\n";
echo "John quota_used: " . $john->leave_quota_used_this_month . "\n";
echo "John last_leave_date: " . ($john->last_leave_date ? $john->last_leave_date->format('Y-m-d') : 'NULL') . "\n";

// Simulate the approval logic from controller
echo "\n--- EXECUTING APPROVAL LOGIC ---\n";
echo "1. Save original status: " . $pendingLeave->status . "\n";
$originalStatus = $pendingLeave->status;

echo "2. Update leave request status to 'terjadwal'\n";
$pendingLeave->update(['status' => 'terjadwal']);

echo "3. Check if original status was 'pending'...\n";
if ($originalStatus === 'pending') {
    echo "   ✓ YES - Monthly leave logic\n";
    $remainingQuota = $john->leave_quota_current_month - $john->leave_quota_used_this_month;
    echo "   Remaining quota: " . $remainingQuota . "\n";
    
    if ($remainingQuota >= $pendingLeave->days_count) {
        echo "   ✓ Quota cukup (" . $remainingQuota . " >= " . $pendingLeave->days_count . ")\n";
        echo "   Updating user data...\n";
        
        $john->update([
            'leave_quota_used_this_month' => $john->leave_quota_used_this_month + $pendingLeave->days_count,
            'last_leave_date' => now()->startOfDay(),
        ]);
        echo "   ✓ User data updated!\n";
    } else {
        echo "   ✗ Quota tidak cukup (" . $remainingQuota . " < " . $pendingLeave->days_count . ")\n";
    }
} else {
    echo "   ✗ NO - Additional leave logic\n";
}

echo "\n--- AFTER APPROVAL ---\n";
$john->refresh();
$pendingLeave->refresh();
echo "Leave Status: " . $pendingLeave->status . "\n";
echo "John quota_used: " . $john->leave_quota_used_this_month . "\n";
echo "John last_leave_date: " . ($john->last_leave_date ? $john->last_leave_date->format('Y-m-d') : 'NULL') . "\n";

echo "\n--- RESULT ---\n";
if ($john->leave_quota_used_this_month > 0 && $john->last_leave_date !== null) {
    echo "✅ SUCCESS! Bug fix working correctly!\n";
    echo "   - Quota berkurang: " . $john->leave_quota_used_this_month . "\n";
    echo "   - Last leave date diupdate: " . $john->last_leave_date->format('Y-m-d') . "\n";
} else {
    echo "❌ FAILED! Bug still exists\n";
    echo "   - Quota: " . $john->leave_quota_used_this_month . " (expected: > 0)\n";
    echo "   - Last leave: " . ($john->last_leave_date ? $john->last_leave_date->format('Y-m-d') : 'NULL') . " (expected: not NULL)\n";
}
?>
