<?php
/**
 * Test: Calendar Tooltip dengan Leave Type dan Reason
 * Verifikasi bahwa tooltip menampilkan:
 * 1. Leave type (Cuti Bulanan / Cuti Tambahan)
 * 2. Reason untuk additional leave
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;
use App\Models\LeaveRequest;
use Carbon\Carbon;

echo "\n╔════════════════════════════════════════════════════════════╗\n";
echo "║  TEST: Calendar Tooltip - Leave Type & Reason             ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Reset
echo "🔄 Resetting data...\n";
LeaveRequest::truncate();
User::query()->update([
    'leave_quota_used_this_month' => 0,
    'leave_balance' => 12,
]);
echo "✅ Data reset\n\n";

$jane = User::where('name', 'Jane Smith')->first();
$john = User::where('name', 'John Doe')->first();

if (!$jane || !$john) {
    echo "❌ Employees not found\n";
    exit;
}

// ============================================================================
// Create test data: Monthly leave and Additional leave
// Dates must be in CURRENT MONTH for calendar visibility
// ============================================================================
echo "📝 Creating test leave requests...\n";

$today = Carbon::now();
$currentMonth = $today->month;
$currentYear = $today->year;

// Create dates in current month
$monthlyStart = Carbon::create($currentYear, $currentMonth, 10);
$monthlyEnd = $monthlyStart->copy();

$additionalStart = Carbon::create($currentYear, $currentMonth, 15);
$additionalEnd = $additionalStart->copy()->addDays(2);

// Monthly leave for Jane
$monthlyLeave = LeaveRequest::create([
    'user_id' => $jane->id,
    'start_date' => $monthlyStart,
    'end_date' => $monthlyEnd,
    'days_count' => 1,
    'type' => 'monthly',
    'status' => 'terjadwal',
    'reason' => '',
]);

// Additional leave for John with reason
$additionalLeave = LeaveRequest::create([
    'user_id' => $john->id,
    'start_date' => $additionalStart,
    'end_date' => $additionalEnd,
    'days_count' => 3,
    'type' => 'additional',
    'status' => 'terjadwal',
    'reason' => 'Menemani keluarga ke rumah sakit',
]);

echo "✅ Monthly leave created (Jane): {$monthlyStart->format('Y-m-d')}\n";
echo "✅ Additional leave created (John): {$additionalStart->format('Y-m-d')} → {$additionalEnd->format('Y-m-d')}\n";
echo "   Reason: {$additionalLeave->reason}\n\n";

// ============================================================================
// Test calendar data structure
// ============================================================================
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  TEST: Calendar Data Structure                            ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

$approvedLeaves = LeaveRequest::where('status', 'terjadwal')
    ->whereYear('start_date', $currentYear)
    ->whereMonth('start_date', $currentMonth)
    ->orWhere(function ($query) use ($currentYear, $currentMonth) {
        $query->where('status', 'terjadwal')
            ->whereYear('end_date', $currentYear)
            ->whereMonth('end_date', $currentMonth);
    })
    ->with('user')
    ->get();

$calendarData = [];
foreach ($approvedLeaves as $leave) {
    $startDate = Carbon::parse($leave->start_date);
    $endDate = Carbon::parse($leave->end_date);
    
    for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
        if ($date->month == $currentMonth && $date->year == $currentYear) {
            $day = $date->day;
            if (!isset($calendarData[$day])) {
                $calendarData[$day] = [];
            }
            $calendarData[$day][] = [
                'name' => $leave->user->name,
                'email' => $leave->user->email,
                'phone' => $leave->user->phone_number ?? '-',
                'type' => $leave->type,
                'reason' => $leave->reason ?? '-',
            ];
        }
    }
}

echo "📊 Calendar Data Structure:\n";
echo json_encode($calendarData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";

// ============================================================================
// Verify monthly leave entry
// ============================================================================
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  VERIFY: Monthly Leave (Jane)                            ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

$monthlyDay = $monthlyStart->day;
$monthly_check = false;

if (isset($calendarData[$monthlyDay])) {
    $monthlyEntry = null;
    foreach ($calendarData[$monthlyDay] as $emp) {
        if ($emp['name'] === 'Jane Smith') {
            $monthlyEntry = $emp;
            break;
        }
    }
    
    if ($monthlyEntry) {
        echo "✅ Found Jane in calendar data on day {$monthlyDay}\n";
        echo "   Name: {$monthlyEntry['name']}\n";
        echo "   Email: {$monthlyEntry['email']}\n";
        echo "   Phone: {$monthlyEntry['phone']}\n";
        echo "   Type: {$monthlyEntry['type']}\n";
        echo "   Reason: {$monthlyEntry['reason']}\n";
        
        if ($monthlyEntry['type'] === 'monthly') {
            echo "\n✅ Monthly leave tooltip will display:\n";
            echo "   - Name: {$monthlyEntry['name']}\n";
            echo "   - Email: {$monthlyEntry['email']}\n";
            echo "   - Phone: {$monthlyEntry['phone']}\n";
            echo "   - 📅 Cuti Bulanan\n";
            $monthly_check = true;
        } else {
            echo "\n❌ Type is not 'monthly'\n";
        }
    } else {
        echo "❌ Jane not found in calendar data for day {$monthlyDay}\n";
    }
} else {
    echo "❌ No calendar data for day {$monthlyDay}\n";
}

echo "\n";

// ============================================================================
// Verify additional leave entry
// ============================================================================
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  VERIFY: Additional Leave (John) with Reason             ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

$additionalDay = $additionalStart->day;
$additional_check = false;

if (isset($calendarData[$additionalDay])) {
    $additionalEntry = null;
    foreach ($calendarData[$additionalDay] as $emp) {
        if ($emp['name'] === 'John Doe') {
            $additionalEntry = $emp;
            break;
        }
    }
    
    if ($additionalEntry) {
        echo "✅ Found John in calendar data on day {$additionalDay}\n";
        echo "   Name: {$additionalEntry['name']}\n";
        echo "   Email: {$additionalEntry['email']}\n";
        echo "   Phone: {$additionalEntry['phone']}\n";
        echo "   Type: {$additionalEntry['type']}\n";
        echo "   Reason: {$additionalEntry['reason']}\n";
        
        if ($additionalEntry['type'] === 'additional' && $additionalEntry['reason'] !== '' && $additionalEntry['reason'] !== '-') {
            echo "\n✅ Additional leave tooltip will display:\n";
            echo "   - Name: {$additionalEntry['name']}\n";
            echo "   - Email: {$additionalEntry['email']}\n";
            echo "   - Phone: {$additionalEntry['phone']}\n";
            echo "   - 📅 Cuti Tambahan\n";
            echo "   - Reason: \"{$additionalEntry['reason']}\"\n";
            $additional_check = true;
        } else {
            echo "\n❌ Type is not 'additional' or reason is empty\n";
        }
    } else {
        echo "❌ John not found in calendar data for day {$additionalDay}\n";
    }
} else {
    echo "❌ No calendar data for day {$additionalDay}\n";
}

echo "\n";

// ============================================================================
// Check routes/web.php code
// ============================================================================
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  CODE VERIFICATION: routes/web.php                       ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

$routePath = __DIR__ . '/routes/web.php';
$routeContent = file_get_contents($routePath);

$hasReasonField = strpos($routeContent, "'reason' => \$leave->reason") !== false;
$hasTypeLabel = strpos($routeContent, "Cuti Bulanan") !== false && strpos($routeContent, "Cuti Tambahan") !== false;
$hasReasonDisplay = strpos($routeContent, "text-blue-300") !== false && strpos($routeContent, "htmlspecialchars") !== false;

echo ($hasReasonField ? "✅" : "❌") . " Reason field added to calendarData\n";
echo ($hasTypeLabel ? "✅" : "❌") . " Leave type labels (Cuti Bulanan/Tambahan) in code\n";
echo ($hasReasonDisplay ? "✅" : "❌") . " Reason display with htmlspecialchars in tooltip\n\n";

$code_check = $hasReasonField && $hasTypeLabel && $hasReasonDisplay;

// ============================================================================
// Check calendar component
// ============================================================================
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  CODE VERIFICATION: calendar.blade.php                   ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

$componentPath = __DIR__ . '/resources/views/components/calendar.blade.php';
$componentContent = file_get_contents($componentPath);

$hasComponentTypeLabel = strpos($componentContent, "Cuti Bulanan") !== false && strpos($componentContent, "Cuti Tambahan") !== false;
$hasComponentReason = strpos($componentContent, "text-blue-300") !== false;

echo ($hasComponentTypeLabel ? "✅" : "❌") . " Leave type labels in component\n";
echo ($hasComponentReason ? "✅" : "❌") . " Reason display in component\n\n";

$component_check = $hasComponentTypeLabel && $hasComponentReason;

// ============================================================================
// FINAL RESULTS
// ============================================================================
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  FINAL TEST RESULTS                                        ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

$results = [
    "Monthly leave displays in calendar" => $monthly_check,
    "Additional leave displays with reason" => $additional_check,
    "routes/web.php properly configured" => $code_check,
    "calendar.blade.php properly configured" => $component_check,
];

foreach ($results as $test => $pass) {
    echo ($pass ? "✅" : "❌") . " {$test}\n";
}

echo "\n";

if ($monthly_check && $additional_check && $code_check && $component_check) {
    echo "🎉 ALL TESTS PASSED!\n\n";
    echo "Calendar tooltip now displays:\n";
    echo "  ✅ Leave type: '📅 Cuti Bulanan' or '📅 Cuti Tambahan'\n";
    echo "  ✅ Reason (for additional leave only)\n";
    echo "  ✅ Employee info: name, email, phone\n\n";
    echo "📋 Tooltip Structure:\n";
    echo "   For Monthly Leave:\n";
    echo "     - Name\n";
    echo "     - Email\n";
    echo "     - Phone\n";
    echo "     - 📅 Cuti Bulanan\n\n";
    echo "   For Additional Leave:\n";
    echo "     - Name\n";
    echo "     - Email\n";
    echo "     - Phone\n";
    echo "     - 📅 Cuti Tambahan\n";
    echo "     - \"Reason text\"\n";
} else {
    echo "❌ SOME TESTS FAILED\n\n";
}

echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  TESTING COMPLETE                                          ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";
