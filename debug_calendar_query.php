<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\LeaveRequest;
use Carbon\Carbon;

echo "==== DEBUG CALENDAR QUERY ====\n\n";

$month = 1;
$year = 2026;

echo "Month: {$month}, Year: {$year}\n\n";

// Test 1: Simple query
echo "1. All terjadwal leaves in January:\n";
$test1 = LeaveRequest::where('status', 'terjadwal')
    ->get();
echo "   Count: {$test1->count()}\n";
foreach ($test1 as $l) {
    echo "   - {$l->user->name} ({$l->start_date} to {$l->end_date})\n";
}

// Test 2: Exact query from routes
echo "\n2. Query from routes/web.php:\n";
$approvedLeaves = LeaveRequest::where('status', 'terjadwal')
    ->whereYear('start_date', $year)
    ->whereMonth('start_date', $month)
    ->orWhere(function ($query) use ($year, $month) {
        $query->where('status', 'terjadwal')
            ->whereYear('end_date', $year)
            ->whereMonth('end_date', $month);
    })
    ->with('user')
    ->get();

echo "   Count: {$approvedLeaves->count()}\n";
foreach ($approvedLeaves as $l) {
    echo "   - {$l->user->name} ({$l->start_date} to {$l->end_date})\n";
}

// Test 3: Build calendarData exactly like routes
echo "\n3. Build calendarData:\n";
$calendarData = [];
foreach ($approvedLeaves as $leave) {
    $startDate = Carbon::parse($leave->start_date);
    $endDate = Carbon::parse($leave->end_date);
    
    echo "   Processing: {$leave->user->name} from {$startDate->format('Y-m-d')} to {$endDate->format('Y-m-d')}\n";
    
    for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
        if ($date->month == $month && $date->year == $year) {
            $day = $date->day;
            if (!isset($calendarData[$day])) {
                $calendarData[$day] = [];
            }
            $calendarData[$day][] = [
                'name' => $leave->user->name,
                'email' => $leave->user->email,
                'phone' => $leave->user->phone_number ?? '-',
                'type' => $leave->type,
            ];
            echo "     → Added to day {$day}\n";
        }
    }
}

echo "\n4. Final calendarData:\n";
echo json_encode($calendarData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";

echo "\n5. Days with data:\n";
foreach ($calendarData as $day => $employees) {
    echo "   Day {$day}: " . count($employees) . " employee(s)\n";
    foreach ($employees as $emp) {
        echo "     - {$emp['name']}\n";
    }
}
