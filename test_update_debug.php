<?php
require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;
use App\Models\LeaveRequest;

echo "==== DEBUG: Check User Update ====\n\n";

$john = User::where('name', 'John Doe')->first();
echo "Initial state:\n";
echo "  ID: " . $john->id . "\n";
echo "  leave_balance: " . $john->leave_balance . "\n\n";

// Try to update directly
echo "Attempting update...\n";
$john->update(['leave_balance' => 9]);

// Check in memory
echo "In-memory value after update:\n";
echo "  leave_balance: " . $john->leave_balance . "\n\n";

// Refresh from DB
echo "Refreshing from DB...\n";
$john->refresh();
echo "After refresh:\n";
echo "  leave_balance: " . $john->leave_balance . "\n\n";

// Check directly from DB
echo "Direct DB query:\n";
$dbUser = User::where('id', $john->id)->first();
echo "  leave_balance: " . $dbUser->leave_balance . "\n";
?>
