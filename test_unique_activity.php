<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\LeaveRequest;

echo "==== TEST UNIQUE ACTIVITY LOGIC ====\n\n";

echo "1. Current recent activity (from database):\n";
$all = LeaveRequest::with('user')->latest()->take(50)->get();
echo "   Total leave requests (take 50): {$all->count()}\n\n";

foreach ($all as $idx => $activity) {
    echo "   {$idx}. {$activity->user->name} (ID #{$activity->id})\n";
}

echo "\n2. Filter unique by user (keep latest only):\n";
$seenUsers = [];
$filtered = $all->filter(function($activity) use (&$seenUsers) {
    if (!in_array($activity->user_id, $seenUsers)) {
        $seenUsers[] = $activity->user_id;
        return true;
    }
    return false;
})->take(10);

echo "   Unique users: {$filtered->count()}\n\n";
foreach ($filtered as $idx => $activity) {
    echo "   {$idx}. {$activity->user->name} (ID #{$activity->id})\n";
}

echo "\n✅ Result:\n";
echo "   - Total requests: {$all->count()}\n";
echo "   - After filtering duplicates: {$filtered->count()}\n";
echo "   - Each user appears only once (latest)\n";
