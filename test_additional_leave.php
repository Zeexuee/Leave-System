<?php
require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;
use App\Models\LeaveRequest;

echo "==== TEST: Additional Leave Approval & Balance Update ====\n\n";

$john = User::where('name', 'John Doe')->first();
echo "Testing with: " . $john->name . "\n";
echo "Initial leave_balance: " . $john->leave_balance . "\n\n";

// Create a new additional leave request (pending_admin)
echo "1. Creating additional leave request (3 days)...\n";
$additionalLeave = LeaveRequest::create([
    'user_id' => $john->id,
    'start_date' => now()->addDays(10),
    'end_date' => now()->addDays(12),
    'days_count' => 3,
    'reason' => 'Test cuti tambahan untuk balance update',
    'type' => 'personal',
    'status' => 'pending_admin',
]);
echo "   ✓ Created Leave Request #" . $additionalLeave->id . " (status: pending_admin)\n";
echo "   Days: " . $additionalLeave->days_count . "\n\n";

echo "2. Before approval:\n";
echo "   John leave_balance: " . $john->leave_balance . "\n\n";

// Simulate the approval logic from controller
echo "3. Executing approval logic...\n";
echo "   - Save original status: " . $additionalLeave->status . "\n";
$originalStatus = $additionalLeave->status;

echo "   - Update status to 'terjadwal'\n";
$additionalLeave->update(['status' => 'terjadwal']);

echo "   - Check if original status was 'pending_admin'...\n";
if ($originalStatus === 'pending_admin') {
    echo "     ✓ YES - Additional leave logic\n";
    
    if ($john->leave_balance >= $additionalLeave->days_count) {
        echo "     ✓ Balance cukup (" . $john->leave_balance . " >= " . $additionalLeave->days_count . ")\n";
        echo "     Updating user data...\n";
        
        $john->update([
            'leave_balance' => $john->leave_balance - $additionalLeave->days_count,
            'last_leave_date' => now()->startOfDay(),
        ]);
        echo "     ✓ User data updated!\n";
    } else {
        echo "     ✗ Balance tidak cukup\n";
    }
} else {
    echo "     ✗ NOT pending_admin\n";
}

echo "\n4. After approval:\n";
$john->refresh();
$additionalLeave->refresh();
echo "   Leave Status: " . $additionalLeave->status . "\n";
echo "   John leave_balance: " . $john->leave_balance . "\n";
echo "   John last_leave_date: " . ($john->last_leave_date ? $john->last_leave_date->format('Y-m-d') : 'NULL') . "\n";

echo "\n--- RESULT ---\n";
$expectedBalance = 12 - 3;
if ($john->leave_balance == $expectedBalance && $john->last_leave_date !== null) {
    echo "✅ SUCCESS! Annual leave balance correctly decreased!\n";
    echo "   - Before: 12 days\n";
    echo "   - After: " . $john->leave_balance . " days\n";
    echo "   - Decrease: 3 days ✓\n";
} else {
    echo "❌ FAILED!\n";
    echo "   - Expected balance: " . $expectedBalance . "\n";
    echo "   - Actual balance: " . $john->leave_balance . "\n";
}
?>
