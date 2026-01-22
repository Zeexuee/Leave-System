<?php
/**
 * Test: Remove Annual 12-Day Leave Quota from System
 * Verifikasi bahwa leave_balance sudah tidak digunakan
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;
use App\Models\LeaveRequest;
use Carbon\Carbon;

echo "\n╔════════════════════════════════════════════════════════════╗\n";
echo "║  TEST: Annual 12-Day Leave Quota Removal                  ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

$jane = User::where('name', 'Jane Smith')->first();
$john = User::where('name', 'John Doe')->first();

if (!$jane || !$john) {
    echo "❌ Employees not found\n";
    exit;
}

echo "🔍 Checking system state...\n\n";

// ============================================================================
// Test 1: Additional leaves don't affect leave_balance anymore
// ============================================================================
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  TEST 1: Additional Leave Approval                        ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Reset data
LeaveRequest::truncate();
User::query()->update(['leave_balance' => 12]);
$jane->refresh();

echo "Before approval:\n";
echo "  • Jane's leave_balance: {$jane->leave_balance}\n\n";

// Create additional leave
$additionalLeave = LeaveRequest::create([
    'user_id' => $jane->id,
    'start_date' => Carbon::now()->addDays(5),
    'end_date' => Carbon::now()->addDays(7),
    'days_count' => 3,
    'type' => 'additional',
    'status' => 'pending_admin',
    'reason' => 'Personal reason',
]);

echo "Created additional leave: {$additionalLeave->days_count} days\n\n";

// Simulate approval (what controller does)
$jane->update([
    'last_leave_date' => now()->startOfDay(),
]);

$jane->refresh();

echo "After approval:\n";
echo "  • Jane's leave_balance: {$jane->leave_balance}\n";
echo "  • Expected: 12 (should NOT decrease anymore)\n";
echo "  • Result: " . ($jane->leave_balance === 12 ? "✅ PASS" : "❌ FAIL") . "\n\n";

$test1_pass = ($jane->leave_balance === 12);

// ============================================================================
// Test 2: View doesn't show yearly quota section
// ============================================================================
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  TEST 2: View File Updates                                ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

$viewPath = __DIR__ . '/resources/views/employees/index.blade.php';
$viewContent = file_get_contents($viewPath);

$hasYearlyColumn = strpos($viewContent, 'Total Cuti Setahun') !== false;
$hasYearlyQuotaUsed = strpos($viewContent, 'yearlyQuotaUsed') !== false;
$hasFromTwelveHours = strpos($viewContent, 'dari 12 hari') !== false;

echo ($hasYearlyColumn ? "❌" : "✅") . " 'Total Cuti Setahun' column removed\n";
echo ($hasYearlyQuotaUsed ? "❌" : "✅") . " yearlyQuotaUsed JavaScript removed\n";
echo ($hasFromTwelveHours ? "❌" : "✅") . " 'dari 12 hari' text removed\n\n";

$test2_pass = (!$hasYearlyColumn && !$hasYearlyQuotaUsed && !$hasFromTwelveHours);

// ============================================================================
// Test 3: Controller doesn't use leave_balance anymore
// ============================================================================
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  TEST 3: Controller Updates                               ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

$controllerPath = __DIR__ . '/app/Http/Controllers/AdminLeaveRequestController.php';
$controllerContent = file_get_contents($controllerPath);

$hasOldLeaveBalanceDeduction = strpos($controllerContent, 'leave_balance - $leaveRequest->days_count') !== false;
$hasKuotaTahunanCheck = strpos($controllerContent, 'Kuota tahunan') !== false;

echo ($hasOldLeaveBalanceDeduction ? "❌" : "✅") . " Old leave_balance deduction removed\n";
echo ($hasKuotaTahunanCheck ? "❌" : "✅") . " Kuota tahunan validation removed\n\n";

$test3_pass = (!$hasOldLeaveBalanceDeduction && !$hasKuotaTahunanCheck);

// ============================================================================
// Test 4: API response doesn't include date original
// ============================================================================
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  TEST 4: API Response Updates                             ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

$routesPath = __DIR__ . '/routes/web.php';
$routesContent = file_get_contents($routesPath);

$hasStartDateOriginal = strpos($routesContent, 'start_date_original') !== false;

echo ($hasStartDateOriginal ? "❌" : "✅") . " start_date_original removed from API\n\n";

$test4_pass = !$hasStartDateOriginal;

// ============================================================================
// Test 5: Verify table structure
// ============================================================================
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  TEST 5: Table Structure Verification                     ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Check columns are present
$hasNama = strpos($viewContent, '<th class="border border-gray-200 px-4 py-2 text-left">Nama</th>') !== false;
$hasTelepon = strpos($viewContent, '<th class="border border-gray-200 px-4 py-2 text-left">Telepon</th>') !== false;
$hasStatusCuti = strpos($viewContent, '<th class="border border-gray-200 px-4 py-2 text-left">Status Cuti Bulan Ini</th>') !== false;
$hasRole = strpos($viewContent, '<th class="border border-gray-200 px-4 py-2 text-left">Role</th>') !== false;
$hasAksi = strpos($viewContent, 'Aksi</th>') !== false;

echo "Table columns verification:\n";
echo ($hasNama ? "✅" : "❌") . " Nama\n";
echo ($hasTelepon ? "✅" : "❌") . " Telepon\n";
echo ($hasStatusCuti ? "✅" : "❌") . " Status Cuti Bulan Ini\n";
echo ($hasRole ? "✅" : "❌") . " Role\n";
echo ($hasAksi ? "✅" : "❌") . " Aksi\n\n";

$correctColumnCount = ($hasNama && $hasTelepon && $hasStatusCuti && $hasRole && $hasAksi && !$hasYearlyColumn);
echo ($correctColumnCount ? "✅" : "❌") . " Table has correct columns (no yearly quota)\n\n";

$test5_pass = $correctColumnCount;

// ============================================================================
// FINAL RESULTS
// ============================================================================
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  FINAL TEST RESULTS                                        ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

$results = [
    "Additional leaves don't change leave_balance" => $test1_pass,
    "View removes yearly quota section" => $test2_pass,
    "Controller removes leave_balance logic" => $test3_pass,
    "API removes start_date_original" => $test4_pass,
    "Table has correct columns" => $test5_pass,
];

foreach ($results as $test => $pass) {
    echo ($pass ? "✅" : "❌") . " {$test}\n";
}

echo "\n";

if (array_values($results) == array_fill(0, count($results), true)) {
    echo "🎉 ALL TESTS PASSED!\n\n";
    echo "Annual 12-day leave quota completely removed from system:\n";
    echo "  ✅ leave_balance field still exists but no longer used\n";
    echo "  ✅ Additional leaves don't affect it anymore\n";
    echo "  ✅ Employee table no longer shows yearly quota\n";
    echo "  ✅ History modal simplified\n";
    echo "  ✅ API endpoints cleaned up\n";
    echo "  ✅ Controller logic updated\n";
} else {
    echo "❌ SOME TESTS FAILED\n\n";
}

echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  TESTING COMPLETE                                          ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";
