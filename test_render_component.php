<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\LeaveRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\View;

echo "==== TEST VIEW RENDERING ====\n\n";

$currentMonth = now()->month;
$currentYear = now()->year;

// Build same data as dashboard route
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
            ];
        }
    }
}

echo "CalendarData: " . json_encode($calendarData) . "\n\n";

// Try to render component
try {
    $rendered = View::make('components.calendar', ['calendarData' => $calendarData])->render();
    
    // Check if amber appears in output
    if (strpos($rendered, 'amber-50') !== false) {
        echo "✅ AMBER CLASS FOUND in rendered output!\n";
    } else {
        echo "❌ AMBER CLASS NOT FOUND in rendered output\n";
    }
    
    // Check if data is in output
    foreach ($calendarData as $day => $employees) {
        foreach ($employees as $emp) {
            if (strpos($rendered, $emp['name']) !== false) {
                echo "✅ Employee '{$emp['name']}' found in output\n";
            } else {
                echo "❌ Employee '{$emp['name']}' NOT found in output\n";
            }
        }
    }
    
    echo "\nFirst 500 chars of rendered output:\n";
    echo substr($rendered, 0, 500) . "\n";
    
} catch (\Exception $e) {
    echo "❌ Error rendering component: " . $e->getMessage() . "\n";
}
