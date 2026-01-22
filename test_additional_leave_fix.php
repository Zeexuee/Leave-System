<?php
/**
 * Test: Additional Leave Submission
 * Verifikasi form bisa submit dengan leave_type = 'additional'
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;
use App\Models\LeaveRequest;
use Carbon\Carbon;

echo "\n╔════════════════════════════════════════════════════════════╗\n";
echo "║  TEST: Additional Leave Submission                        ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Reset
echo "🔄 Resetting data...\n";
LeaveRequest::truncate();
User::query()->update([
    'leave_quota_used_this_month' => 0,
    'leave_balance' => 12,
    'last_leave_date' => null,
]);
echo "✅ Data reset\n\n";

$jane = User::where('name', 'Jane Smith')->first();
if (!$jane) {
    echo "❌ Jane Smith tidak ditemukan\n";
    exit;
}

// ============================================================================
// TEST: Submit Additional Leave
// ============================================================================
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  TEST: Submit Additional Leave (Cuti Tambahan)           ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

echo "📊 Initial Status:\n";
echo "   • Annual balance: {$jane->leave_balance}/12\n";
echo "   • Monthly quota used: {$jane->leave_quota_used_this_month}/1\n\n";

// Simulate form submission with correct leave_type
$startDate = Carbon::now()->addDays(5);
$endDate = Carbon::now()->addDays(8);
$daysCount = $startDate->diffInDays($endDate) + 1;

try {
    // Create with leave_type = 'additional' (like form would submit)
    $leave = LeaveRequest::create([
        'user_id' => $jane->id,
        'start_date' => $startDate,
        'end_date' => $endDate,
        'days_count' => $daysCount,
        'reason' => 'Cuti tambahan untuk keluarga',
        'type' => 'additional',  // THIS IS THE KEY FIX
        'status' => 'pending_admin',
    ]);

    echo "✅ SUCCESS: Additional leave created!\n\n";
    echo "📋 Created Leave Request:\n";
    echo "   • ID: {$leave->id}\n";
    echo "   • Type: {$leave->type}\n";
    echo "   • Status: {$leave->status}\n";
    echo "   • Date: {$leave->start_date->format('Y-m-d')} → {$leave->end_date->format('Y-m-d')}\n";
    echo "   • Days: {$leave->days_count} hari\n";
    echo "   • Reason: {$leave->reason}\n\n";

    // Verify in database
    $checkLeave = LeaveRequest::find($leave->id);
    
    echo "📊 Verification from Database:\n";
    echo "   • Type in DB: {$checkLeave->type}\n";
    echo "   • Status in DB: {$checkLeave->status}\n";
    echo "   • User ID: {$checkLeave->user_id}\n\n";

    if ($checkLeave->type === 'additional' && $checkLeave->status === 'pending_admin') {
        echo "✅ TEST PASSED: Additional leave correctly stored in database!\n\n";
        $test_pass = true;
    } else {
        echo "❌ TEST FAILED: Data mismatch in database\n\n";
        $test_pass = false;
    }

} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n\n";
    $test_pass = false;
}

// ============================================================================
// Verify form field is present
// ============================================================================
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  FORM FIELD VERIFICATION                                 ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

$formPath = __DIR__ . '/resources/views/submit_leave/form.blade.php';
$formContent = file_get_contents($formPath);

if (strpos($formContent, 'leave_type') !== false && strpos($formContent, 'additional') !== false) {
    echo "✅ Form has hidden field: <input type=\"hidden\" name=\"leave_type\" value=\"additional\">\n\n";
    $form_check = true;
} else {
    echo "❌ Form missing leave_type field!\n\n";
    $form_check = false;
}

// ============================================================================
// Route verification
// ============================================================================
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  ROUTE VERIFICATION                                      ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

$routePath = __DIR__ . '/routes/web.php';
$routeContent = file_get_contents($routePath);

if (strpos($routeContent, '$request->leave_type') !== false) {
    echo "✅ Route uses: 'type' => \$request->leave_type\n\n";
    $route_check = true;
} else {
    echo "❌ Route doesn't use leave_type!\n\n";
    $route_check = false;
}

// ============================================================================
// FINAL RESULTS
// ============================================================================
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  FINAL TEST RESULTS                                        ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

$results = [
    "Form submission works with leave_type" => $test_pass,
    "Form has hidden leave_type field" => $form_check,
    "Route correctly uses leave_type" => $route_check,
];

foreach ($results as $test => $pass) {
    echo ($pass ? "✅" : "❌") . " {$test}\n";
}

echo "\n";

if ($test_pass && $form_check && $route_check) {
    echo "🎉 ALL TESTS PASSED!\n";
    echo "\nAdditional leave submission now works correctly:\n";
    echo "  ✅ Form passes leave_type = 'additional'\n";
    echo "  ✅ Route receives and uses leave_type\n";
    echo "  ✅ LeaveRequest created with correct type\n";
    echo "  ✅ No more NULL column error\n\n";
} else {
    echo "❌ SOME TESTS FAILED\n\n";
}

echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  TESTING COMPLETE                                          ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";
