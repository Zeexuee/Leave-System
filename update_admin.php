<?php
require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;

echo "==== Update Admin User ====\n\n";

$admin = User::where('email', 'admin@test.com')->first();

if ($admin) {
    $admin->update(['is_admin' => true]);
    echo "✓ Admin user diupdate!\n";
    echo "Email: " . $admin->email . "\n";
    echo "is_admin: " . ($admin->is_admin ? "✓ YES" : "✗ NO") . "\n";
} else {
    echo "✗ Admin user tidak ditemukan!\n";
}
