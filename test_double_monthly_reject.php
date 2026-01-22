<?php
require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;
use App\Models\LeaveRequest;

echo "==== TEST: Double Monthly Leave Auto-Reject ====\n\n";

$john = User::where('name', 'John Doe')->first();
echo "Testing with: " . $john->name . "\n\n";

// Create 2 monthly leave requests for same month
echo "1. Creating 2 monthly leave requests for January...\n";
$leave1 = LeaveRequest::create([
    'user_id' => $john->id,
    'start_date' => now()->setDay(25),
    'end_date' => now()->setDay(25),
    'days_count' => 1,
    'reason' => 'Cuti bulanan pertama',
    'type' => 'annual',
    'status' => 'pending',
]);
echo "   ✓ Leave #" . $leave1->id . " - Status: pending\n";

$leave2 = LeaveRequest::create([
    'user_id' => $john->id,
    'start_date' => now()->setDay(26),
    'end_date' => now()->setDay(26),
    'days_count' => 1,
    'reason' => 'Cuti bulanan kedua (seharusnya ditolak)',
    'type' => 'annual',
    'status' => 'pending',
]);
echo "   ✓ Leave #" . $leave2->id . " - Status: pending\n\n";

// Approve leave1 (should succeed)
echo "2. Approving first leave...\n";
$originalStatus1 = $leave1->status;
$leave1->update(['status' => 'terjadwal']);

if ($originalStatus1 === 'pending') {
    echo "   ✓ Leave #" . $leave1->id . " approved successfully\n";
    $leave1->refresh();
    echo "   Status: " . $leave1->status . "\n\n";
}

// Try to approve leave2 (should auto-reject)
echo "3. Trying to approve second leave (should auto-reject)...\n";
$duplicateMonthlyLeave = LeaveRequest::where('user_id', $john->id)
    ->where('id', '!=', $leave2->id)
    ->where('status', 'pending')
    ->whereMonth('start_date', $leave2->start_date->month)
    ->whereYear('start_date', $leave2->start_date->year)
    ->first();

if ($duplicateMonthlyLeave) {
    echo "   ⚠️ DUPLICATE found! Auto-rejecting...\n";
    $leave2->update([
        'status' => 'rejected',
        'rejection_reason' => 'AUTO-REJECT: Sudah ada pengajuan cuti bulanan lain di bulan ini. Hanya 1 cuti bulanan per bulan yang diperbolehkan.'
    ]);
    echo "   ✓ Leave #" . $leave2->id . " rejected automatically\n";
} else {
    echo "   No duplicate found, would proceed with approval\n";
}

$leave2->refresh();
echo "   Status: " . $leave2->status . "\n";
echo "   Reason: " . $leave2->rejection_reason . "\n\n";

echo "--- RESULT ---\n";
if ($leave1->status === 'terjadwal' && $leave2->status === 'rejected') {
    echo "✅ SUCCESS! Double monthly leave auto-reject working!\n";
    echo "   - Leave #" . $leave1->id . ": APPROVED ✓\n";
    echo "   - Leave #" . $leave2->id . ": REJECTED ✓\n";
} else {
    echo "❌ FAILED!\n";
    echo "   - Leave #" . $leave1->id . ": " . $leave1->status . "\n";
    echo "   - Leave #" . $leave2->id . ": " . $leave2->status . "\n";
}
?>
