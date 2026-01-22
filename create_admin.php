<?php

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
echo "\n";
echo "Siap untuk testing dari awal! 🚀\n";
