<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\LeaveRequest;
use Carbon\Carbon;

echo "==== CHECK APPROVED LEAVES ====\n\n";

$currentMonth = now()->month;
$currentYear = now()->year;

// Get approved leaves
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

echo "Approved leaves in {$currentMonth}/{$currentYear}: {$approvedLeaves->count()}\n\n";

if ($approvedLeaves->count() > 0) {
    foreach ($approvedLeaves as $leave) {
        echo "ID #{$leave->id} - {$leave->user->name}\n";
        echo "  Email: {$leave->user->email}\n";
        echo "  Phone: {$leave->user->phone_number}\n";
        echo "  Type: {$leave->type}\n";
        echo "  Dates: {$leave->start_date} to {$leave->end_date}\n";
        echo "  Status: {$leave->status}\n\n";
    }
} else {
    echo "⚠️ No approved leaves found!\n";
    echo "Create and approve a leave request first.\n";
}
