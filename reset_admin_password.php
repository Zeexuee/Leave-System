<?php
require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "==== Reset Admin Password ====\n\n";

// Cari admin user
$admin = User::where('email', 'admin@test.com')->first();

if (!$admin) {
    echo "✗ Admin user tidak ditemukan!\n";
    exit;
}

// Set password baru ke "password123"
$newPassword = "password123";
$admin->password = Hash::make($newPassword);
$admin->is_admin = true;
$admin->save();

echo "✓ Password admin berhasil direset!\n\n";
echo "Email: " . $admin->email . "\n";
echo "Password baru: " . $newPassword . "\n";
echo "is_admin: " . ($admin->is_admin ? "✓ YES" : "✗ NO") . "\n";
?>
