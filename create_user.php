<?php
require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;

$user = User::create([
    'name' => 'Admin User',
    'email' => 'admin@test.com',
    'password' => bcrypt('password123'),
    'is_admin' => true,
]);

echo "User berhasil dibuat!\n";
echo "Email: " . $user->email . "\n";
echo "Password: password123\n";
