#!/usr/bin/env php
<?php

// Load Laravel
require __DIR__.'/bootstrap/app.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);

$status = $kernel->handle(
    $input = new \Symfony\Component\Console\Input\StringInput('tinker'),
    new \Symfony\Component\Console\Output\BufferedOutput
);

// Execute in tinker
$tinker = app(\Psy\Shell::class);

$tinker->run(function() {
    use App\Models\User;
    use Illuminate\Support\Facades\Hash;

    // Hapus user yang sudah ada
    User::truncate();

    // Buat super admin user
    $admin = User::create([
        'name' => 'Admin Super',
        'email' => 'admin@absen.local',
        'password' => Hash::make('password123'),
        'role' => 'admin',
        'is_admin' => true,
        'phone_number' => '081234567890',
        'join_date' => now(),
        'leave_quota_current_month' => 1,
        'leave_quota_used_this_month' => 0,
        'leave_balance' => 12,
        'last_leave_date' => null,
    ]);

    echo "✅ Super Admin berhasil dibuat!\n";
    echo "📧 Email: admin@absen.local\n";
    echo "🔑 Password: password123\n";
    echo "👤 Nama: Admin Super\n";
    exit(0);
});
