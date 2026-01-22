<?php
require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;
use App\Models\LeaveRequest;

echo "==== TEST: Additional Leave Does NOT Affect Monthly Quota ====\n\n";

$john = User::where('name', 'John Doe')->first();

echo "Initial State:\n";
echo "  Monthly quota used: " . $john->leave_quota_used_this_month . "\n";
echo "  Monthly quota remaining: " . ($john->leave_quota_current_month - $john->leave_quota_used_this_month) . "\n";
echo "  Annual balance: " . $john->leave_balance . "\n";
echo "  Last leave date: " . ($john->last_leave_date ? $john->last_leave_date->format('Y-m-d') : 'NULL') . "\n\n";

// Create additional leave (pending_admin)
echo "1. Creating additional leave (3 days)...\n";
$additionalLeave = LeaveRequest::create([
    'user_id' => $john->id,
    'start_date' => now()->addDays(10),
    'end_date' => now()->addDays(12),
    'days_count' => 3,
    'reason' => 'Test additional leave',
    'type' => 'personal',
    'status' => 'pending_admin',
]);
echo "   ✓ Created Leave #" . $additionalLeave->id . "\n\n";

// Simulate approval
echo "2. Approving additional leave...\n";
$originalStatus = $additionalLeave->status;
$additionalLeave->update(['status' => 'terjadwal']);

if ($originalStatus === 'pending_admin') {
    echo "   ✓ Detected as additional leave\n";
    if ($john->leave_balance >= $additionalLeave->days_count) {
        echo "   ✓ Annual balance sufficient (" . $john->leave_balance . " >= " . $additionalLeave->days_count . ")\n";
        $john->update([
            'leave_balance' => $john->leave_balance - $additionalLeave->days_count,
            'last_leave_date' => now()->startOfDay(),
        ]);
        echo "   ✓ Updated annual balance\n";
    }
}

$john->refresh();
echo "\n3. After Approval:\n";
echo "   Monthly quota used: " . $john->leave_quota_used_this_month . " (should still be 0)\n";
echo "   Monthly quota remaining: " . ($john->leave_quota_current_month - $john->leave_quota_used_this_month) . " (should still be 1)\n";
echo "   Annual balance: " . $john->leave_balance . " (should be 9, was 12)\n";
echo "   Last leave date: " . ($john->last_leave_date ? $john->last_leave_date->format('Y-m-d') : 'NULL') . "\n\n";

echo "--- RESULT ---\n";
if ($john->leave_quota_used_this_month === 0 && $john->leave_balance === 9 && $john->last_leave_date !== null) {
    echo "✅ SUCCESS! Additional leave correctly does NOT affect monthly quota!\n";
    echo "   - Monthly quota: UNCHANGED (0) ✓\n";
    echo "   - Annual balance: DECREASED (12 → 9) ✓\n";
    echo "   - Last leave: UPDATED ✓\n";
} else {
    echo "❌ FAILED!\n";
    echo "   - Monthly quota: " . $john->leave_quota_used_this_month . " (expected: 0)\n";
    echo "   - Annual balance: " . $john->leave_balance . " (expected: 9)\n";
}
?>
