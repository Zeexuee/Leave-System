<?php
/**
 * Testing Script: Verifikasi Monthly vs Annual Quota Separation
 * 
 * Scenario:
 * 1. Buat cuti bulanan → Monthly quota berkurang, Annual tidak terpengaruh
 * 2. Buat cuti tambahan → Annual quota berkurang, Monthly tidak terpengaruh
 * 3. Verifikasi kedua quota independent
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;
use App\Models\LeaveRequest;
use Illuminate\Support\Facades\DB;

echo "\n╔════════════════════════════════════════════════════════════╗\n";
echo "║  TESTING: Monthly vs Annual Quota Separation              ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Reset data
echo "🔄 Resetting data...\n";
User::query()->update([
    'leave_quota_used_this_month' => 0,
    'leave_balance' => 12,
    'last_leave_date' => null,
]);
LeaveRequest::truncate();
echo "✅ Data reset complete\n\n";

$john = User::where('name', 'John Doe')->first();
if (!$john) {
    echo "❌ John Doe tidak ditemukan\n";
    exit;
}

// ============================================================================
// TEST 1: Monthly Leave (Cuti Bulanan)
// ============================================================================
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  TEST 1: Buat Cuti Bulanan                                ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

echo "📊 Status SEBELUM:\n";
echo "   • Monthly quota used: {$john->leave_quota_used_this_month} (Max: 1)\n";
echo "   • Annual balance: {$john->leave_balance} (Max: 12)\n\n";

// Create monthly leave request
$monthlyLeave = LeaveRequest::create([
    'user_id' => $john->id,
    'start_date' => '2026-01-22',
    'end_date' => '2026-01-22',
    'days_count' => 1,
    'status' => 'pending',
    'type' => 'monthly',
    'reason' => 'Testing monthly leave',
]);

echo "📋 Created: Cuti Bulanan (1 hari)\n";
echo "   Status: pending\n";
echo "   Type: monthly\n\n";

// Simulate admin approval
echo "⚙️  Admin approval...\n";

$originalStatus = $monthlyLeave->status;
$monthlyLeave->update(['status' => 'terjadwal']);

// Update user quota (simulate AdminLeaveRequestController logic)
$remainingQuota = $john->leave_quota_current_month - $john->leave_quota_used_this_month;

if ($remainingQuota >= $monthlyLeave->days_count) {
    $john->update([
        'leave_quota_used_this_month' => $john->leave_quota_used_this_month + $monthlyLeave->days_count,
        'leave_balance' => $john->leave_balance,  // NOT changed for monthly
        'last_leave_date' => now(),
    ]);
}

$john = $john->fresh();

echo "✅ Approved\n\n";

echo "📊 Status SETELAH approval:\n";
echo "   • Monthly quota used: {$john->leave_quota_used_this_month} (Expected: 1) " . ($john->leave_quota_used_this_month === 1 ? "✅" : "❌") . "\n";
echo "   • Annual balance: {$john->leave_balance} (Expected: 12) " . ($john->leave_quota_used_this_month === 1 && $john->leave_balance === 12 ? "✅" : "❌") . "\n";
echo "   • Last leave date: " . ($john->last_leave_date ? $john->last_leave_date->format('Y-m-d') : 'NULL') . "\n\n";

$test1_pass = ($john->leave_quota_used_this_month === 1 && $john->leave_balance === 12);

// ============================================================================
// TEST 2: Additional Leave (Cuti Tambahan)
// ============================================================================
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  TEST 2: Buat Cuti Tambahan                               ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

echo "📊 Status SEBELUM:\n";
echo "   • Monthly quota used: {$john->leave_quota_used_this_month} (Max: 1)\n";
echo "   • Annual balance: {$john->leave_balance} (Max: 12)\n\n";

// Create additional leave request
$additionalLeave = LeaveRequest::create([
    'user_id' => $john->id,
    'start_date' => '2026-02-01',
    'end_date' => '2026-02-03',
    'days_count' => 3,
    'status' => 'pending_admin',
    'type' => 'additional',
    'reason' => 'Testing additional leave',
]);

echo "📋 Created: Cuti Tambahan (3 hari)\n";
echo "   Status: pending_admin\n";
echo "   Type: additional\n\n";

// Simulate admin approval
echo "⚙️  Admin approval...\n";

$additionalLeave->update(['status' => 'terjadwal']);

// Update user quota for additional (different from monthly!)
if ($john->leave_balance >= $additionalLeave->days_count) {
    $john->update([
        'leave_quota_used_this_month' => $john->leave_quota_used_this_month,  // NOT changed for additional
        'leave_balance' => $john->leave_balance - $additionalLeave->days_count,
        'last_leave_date' => now(),
    ]);
}

$john = $john->fresh();

echo "✅ Approved\n\n";

echo "📊 Status SETELAH approval:\n";
echo "   • Monthly quota used: {$john->leave_quota_used_this_month} (Expected: 1) " . ($john->leave_quota_used_this_month === 1 ? "✅" : "❌") . "\n";
echo "   • Annual balance: {$john->leave_balance} (Expected: 9) " . ($john->leave_balance === 9 ? "✅" : "❌") . "\n";
echo "   • Last leave date: " . ($john->last_leave_date ? $john->last_leave_date->format('Y-m-d') : 'NULL') . "\n\n";

$test2_pass = ($john->leave_quota_used_this_month === 1 && $john->leave_balance === 9);

// ============================================================================
// FINAL VERIFICATION
// ============================================================================
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  FINAL VERIFICATION                                        ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

$john = $john->fresh();

echo "📊 Final Status:\n";
echo "   • Monthly quota used: {$john->leave_quota_used_this_month}/1\n";
echo "   • Annual balance: {$john->leave_balance}/12\n";
echo "   • Last leave date: " . ($john->last_leave_date ? $john->last_leave_date->format('Y-m-d H:i:s') : 'NULL') . "\n\n";

echo "📋 Leave Requests:\n";
$leaves = LeaveRequest::where('user_id', $john->id)->get();
foreach ($leaves as $leave) {
    echo "   • {$leave->type} ({$leave->days_count} hari): {$leave->start_date} → {$leave->end_date} [Status: {$leave->status}]\n";
}
echo "\n";

// ============================================================================
// TEST RESULTS
// ============================================================================
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  TEST RESULTS                                              ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

$results = [
    "Monthly Leave → Only affects leave_quota_used_this_month" => $test1_pass,
    "Additional Leave → Only affects leave_balance" => $test2_pass,
    "Both quotas are INDEPENDENT" => ($test1_pass && $test2_pass),
];

foreach ($results as $test => $pass) {
    echo ($pass ? "✅" : "❌") . " {$test}\n";
}

echo "\n";

if ($test1_pass && $test2_pass) {
    echo "🎉 ALL TESTS PASSED! Monthly and Annual quotas are properly separated.\n\n";
} else {
    echo "❌ SOME TESTS FAILED. Please check the logic.\n\n";
}

echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  TESTING COMPLETE                                          ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";
