<?php
require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\DB;

echo "==== Update Admin dengan Raw Query ====\n\n";

// Update langsung di database
DB::table('users')
    ->where('email', 'admin@test.com')
    ->update(['is_admin' => 1]);

echo "✓ Database updated\n\n";

// Check lagi
$admin = User::where('email', 'admin@test.com')->first();
echo "Email: " . $admin->email . "\n";
echo "is_admin value: " . $admin->is_admin . " (type: " . gettype($admin->is_admin) . ")\n";
echo "is_admin boolean: " . ($admin->is_admin ? "✓ YES" : "✗ NO") . "\n";

// Try dengan fresh
$admin->refresh();
echo "\nAfter refresh:\n";
echo "is_admin value: " . $admin->is_admin . "\n";
echo "is_admin boolean: " . ($admin->is_admin ? "✓ YES" : "✗ NO") . "\n";
