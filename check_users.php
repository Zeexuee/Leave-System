<?php
require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;

echo "==== Daftar Users ====\n\n";

$users = User::all();
foreach ($users as $user) {
    echo "Email: " . $user->email . "\n";
    echo "  Name: " . $user->name . "\n";
    echo "  is_admin: " . ($user->is_admin ? "✓ YES (Admin)" : "✗ NO (User Biasa)") . "\n";
    echo "\n";
}

echo "\nTotal users: " . count($users) . "\n";
