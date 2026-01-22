<?php
/**
 * Script untuk reset semua user data ke kondisi awal
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;

echo "\n==== RESET SEMUA USER DATA ====\n\n";

$users = User::select('id', 'name', 'leave_quota_used_this_month', 'leave_balance', 'last_leave_date')->get();

echo "📊 Data SEBELUM reset:\n";
foreach ($users as $user) {
    echo "  • {$user->name}: monthly_used={$user->leave_quota_used_this_month}, annual={$user->leave_balance}, last_date={$user->last_leave_date}\n";
}

echo "\n⚠️  KONFIRMASI: Reset semua user ke data awal? (y/n): ";
$input = trim(fgets(STDIN));

if (strtolower($input) !== 'y') {
    echo "❌ Dibatalkan\n\n";
    exit;
}

echo "\n🔄 Mereset data...\n";

User::query()->update([
    'leave_quota_used_this_month' => 0,
    'leave_balance' => 12,
    'last_leave_date' => null,
]);

echo "✅ Semua user data berhasil direset!\n\n";

echo "📊 Data SETELAH reset:\n";
$users = User::select('id', 'name', 'leave_quota_used_this_month', 'leave_balance', 'last_leave_date')->get();
foreach ($users as $user) {
    echo "  • {$user->name}: monthly_used={$user->leave_quota_used_this_month}, annual={$user->leave_balance}, last_date={$user->last_leave_date}\n";
}

echo "\n==== SELESAI ====\n\n";
