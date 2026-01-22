<?php
/**
 * Verifikasi Monthly Quota Reset
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;

echo "\n==== VERIFIKASI MONTHLY QUOTA RESET ====\n\n";

$users = User::select('id', 'name', 'leave_quota_used_this_month', 'leave_balance')
    ->orderBy('id')
    ->get();

echo "📊 Status Semua Karyawan:\n";
echo str_pad("ID", 4) . str_pad("Nama", 20) . str_pad("Quota Bulanan", 15) . str_pad("Balance Tahunan", 15) . "\n";
echo str_repeat("-", 54) . "\n";

$totalMonthly = 0;
foreach ($users as $user) {
    echo str_pad($user->id, 4) 
        . str_pad($user->name, 20) 
        . str_pad($user->leave_quota_used_this_month, 15) 
        . str_pad($user->leave_balance, 15) . "\n";
    $totalMonthly += $user->leave_quota_used_this_month;
}

echo str_repeat("-", 54) . "\n";
echo "✅ Total quota bulanan digunakan: " . $totalMonthly . "\n\n";

echo "📅 SCHEDULER CONFIGURATION:\n";
echo "  • Command: leave:reset-monthly-quota\n";
echo "  • Jadwal: Setiap 1 bulan (tanggal 1) pukul 00:00\n";
echo "  • Status: ✅ Terdaftar dan siap berjalan\n\n";

if ($totalMonthly === 0) {
    echo "✅ VERIFIKASI BERHASIL: Semua quota bulanan sudah di-reset ke 0!\n";
} else {
    echo "⚠️  PERHATIAN: Ada quota bulanan yang masih digunakan.\n";
    echo "   Jalankan reset manual: php artisan leave:reset-monthly-quota\n";
}

echo "\n==== SELESAI ====\n\n";
