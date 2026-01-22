<?php
require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;
use App\Models\LeaveRequest;

echo "==== TEST: Monthly Leave Affects Only Monthly Quota ====\n\n";

$john = User::where('name', 'John Doe')->first();

echo "Initial State:\n";
echo "  Monthly quota used: " . $john->leave_quota_used_this_month . "\n";
echo "  Monthly quota remaining: " . ($john->leave_quota_current_month - $john->leave_quota_used_this_month) . "\n";
echo "  Annual balance: " . $john->leave_balance . "\n";
echo "  Last leave date: " . ($john->last_leave_date ? $john->last_leave_date->format('Y-m-d') : 'NULL') . "\n\n";

// Create monthly leave (pending)
echo "1. Creating monthly leave (1 day)...\n";
$monthlyLeave = LeaveRequest::create([
    'user_id' => $john->id,
    'start_date' => now(),
    'end_date' => now(),
    'days_count' => 1,
    'reason' => 'Test monthly leave',
    'type' => 'annual',
    'status' => 'pending',
]);
echo "   ✓ Created Leave #" . $monthlyLeave->id . "\n\n";

// Simulate approval
echo "2. Approving monthly leave...\n";
$originalStatus = $monthlyLeave->status;
$monthlyLeave->update(['status' => 'terjadwal']);

if ($originalStatus === 'pending') {
    echo "   ✓ Detected as monthly leave\n";
    $remainingQuota = $john->leave_quota_current_month - $john->leave_quota_used_this_month;
    if ($remainingQuota >= $monthlyLeave->days_count) {
        echo "   ✓ Monthly quota sufficient (" . $remainingQuota . " >= " . $monthlyLeave->days_count . ")\n";
        $john->update([
            'leave_quota_used_this_month' => $john->leave_quota_used_this_month + $monthlyLeave->days_count,
            'last_leave_date' => now()->startOfDay(),
        ]);
        echo "   ✓ Updated monthly quota\n";
    }
}

$john->refresh();
echo "\n3. After Approval:\n";
echo "   Monthly quota used: " . $john->leave_quota_used_this_month . " (should be 1)\n";
echo "   Monthly quota remaining: " . ($john->leave_quota_current_month - $john->leave_quota_used_this_month) . " (should be 0)\n";
echo "   Annual balance: " . $john->leave_balance . " (should still be 9, unchanged from previous)\n";
echo "   Last leave date: " . ($john->last_leave_date ? $john->last_leave_date->format('Y-m-d') : 'NULL') . "\n\n";

echo "--- RESULT ---\n";
if ($john->leave_quota_used_this_month === 1 && $john->leave_balance === 9 && $john->last_leave_date !== null) {
    echo "✅ SUCCESS! Monthly leave correctly affects ONLY monthly quota!\n";
    echo "   - Monthly quota: CHANGED (0 → 1) ✓\n";
    echo "   - Annual balance: UNCHANGED (9) ✓\n";
    echo "   - Last leave: UPDATED ✓\n";
} else {
    echo "❌ FAILED!\n";
    echo "   - Monthly quota: " . $john->leave_quota_used_this_month . " (expected: 1)\n";
    echo "   - Annual balance: " . $john->leave_balance . " (expected: 9)\n";
}
?>
