<?php
/**
 * Script untuk test reset monthly leave quota
 * Menunjukkan bahwa setiap karyawan akan di-reset pada awal bulan
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;

echo "==== TEST RESET MONTHLY LEAVE QUOTA ====\n\n";

// Dapatkan 3 karyawan pertama
$employees = User::limit(3)->get(['id', 'name', 'leave_quota_used_this_month']);

if ($employees->isEmpty()) {
    echo "❌ Tidak ada karyawan dalam database\n";
    exit;
}

echo "📊 SEBELUM RESET:\n";
$total_used = 0;
foreach ($employees as $emp) {
    echo "  • {$emp->name}: leave_quota_used_this_month = {$emp->leave_quota_used_this_month}\n";
    $total_used += $emp->leave_quota_used_this_month;
}
echo "  Total quota digunakan: {$total_used}\n\n";

// Update beberapa karyawan agar punya quota yang dipakai
User::where('id', '<=', 3)->update(['leave_quota_used_this_month' => 1]);

echo "🔄 SETELAH SIMULASI PENGGUNAAN:\n";
$employees->fresh();
$employees = User::limit(3)->get(['id', 'name', 'leave_quota_used_this_month']);
foreach ($employees as $emp) {
    echo "  • {$emp->name}: leave_quota_used_this_month = {$emp->leave_quota_used_this_month}\n";
}
echo "\n";

echo "⚙️  MENJALANKAN RESET COMMAND...\n";
$exitCode = \Artisan::call('leave:reset-monthly-quota');

echo "\n✅ SETELAH RESET:\n";
$employees = User::limit(3)->get(['id', 'name', 'leave_quota_used_this_month']);
foreach ($employees as $emp) {
    echo "  • {$emp->name}: leave_quota_used_this_month = {$emp->leave_quota_used_this_month}\n";
}

echo "\n📅 SCHEDULER CONFIGURATION:\n";
echo "  • Dijalankan: Setiap bulan pada tanggal 1 pukul 00:00 (tengah malam)\n";
echo "  • Command: php artisan leave:reset-monthly-quota\n";
echo "  • Requirement: Laravel Scheduler harus running (cron job)\n";
echo "\n💡 SETUP CRON JOB:\n";
echo "  Tambahkan ke crontab (crontab -e):\n";
echo "  * * * * * cd " . dirname(__FILE__) . " && php artisan schedule:run >> /dev/null 2>&1\n";
echo "\n✅ TEST SELESAI!\n";
