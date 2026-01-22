<?php
require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;
use App\Models\LeaveRequest;
use Carbon\Carbon;

echo "==== Membuat Test Data ====\n\n";

// 1. Get or Create Admin User
$admin = User::firstOrCreate(
    ['email' => 'admin@test.com'],
    [
        'name' => 'Admin User',
        'password' => bcrypt('password123'),
        'is_admin' => true,
    ]
);
echo "✓ Admin: " . $admin->email . "\n";

// 2. Create Regular Employee
$employee1 = User::firstOrCreate(
    ['email' => 'john@test.com'],
    [
        'name' => 'John Doe',
        'password' => bcrypt('password123'),
        'is_admin' => false,
    ]
);
echo "✓ Employee 1: " . $employee1->email . "\n";

$employee2 = User::firstOrCreate(
    ['email' => 'jane@test.com'],
    [
        'name' => 'Jane Smith',
        'password' => bcrypt('password123'),
        'is_admin' => false,
    ]
);
echo "✓ Employee 2: " . $employee2->email . "\n";

// 3. Delete existing leaves to start fresh
LeaveRequest::whereIn('user_id', [$employee1->id, $employee2->id])->delete();
echo "\n✓ Leave requests lama dihapus\n";

// 4. Create some leave requests with different statuses
// Pending leave (menunggu approval)
$pendingLeave = LeaveRequest::create([
    'user_id' => $employee1->id,
    'start_date' => Carbon::now()->addDays(5),
    'end_date' => Carbon::now()->addDays(7),
    'days_count' => 3,
    'reason' => 'Keperluan keluarga',
    'type' => 'annual',
    'status' => 'pending_admin',
]);
echo "✓ Pending leave dibuat (Employee 1)\n";

// Scheduled leave (sudah di-approve)
$scheduledLeave = LeaveRequest::create([
    'user_id' => $employee2->id,
    'start_date' => Carbon::now()->addDays(2),
    'end_date' => Carbon::now()->addDays(3),
    'days_count' => 2,
    'reason' => 'Liburan',
    'type' => 'annual',
    'status' => 'terjadwal',
]);
echo "✓ Scheduled leave dibuat (Employee 2)\n";

// Monthly leave
$monthlyLeave = LeaveRequest::create([
    'user_id' => $employee1->id,
    'start_date' => Carbon::now()->addDays(1),
    'end_date' => Carbon::now()->addDays(1),
    'days_count' => 1,
    'reason' => 'Cuti bulanan',
    'type' => 'monthly',
    'status' => 'pending',
]);
echo "✓ Monthly leave dibuat (Employee 1)\n";

echo "\n==== Selesai! ====\n";
echo "\nAkun untuk login:\n";
echo "1. ADMIN:\n";
echo "   Email: admin@test.com\n";
echo "   Password: password123\n\n";
echo "2. EMPLOYEE:\n";
echo "   Email: john@test.com\n";
echo "   Password: password123\n\n";
echo "   Email: jane@test.com\n";
echo "   Password: password123\n";
