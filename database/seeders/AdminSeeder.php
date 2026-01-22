<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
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

        $this->command->info('✅ Super Admin berhasil dibuat!');
        $this->command->info('📧 Email: admin@absen.local');
        $this->command->info('🔑 Password: password123');
    }
}
