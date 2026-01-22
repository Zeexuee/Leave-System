<?php
/**
 * Script untuk menghapus semua data liburan
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\LeaveRequest;

echo "\n==== MENGHAPUS SEMUA DATA LIBURAN ====\n\n";

$count = LeaveRequest::count();
echo "📊 Jumlah data liburan yang akan dihapus: {$count}\n\n";

if ($count === 0) {
    echo "✅ Tidak ada data liburan untuk dihapus\n\n";
    exit;
}

echo "⚠️  KONFIRMASI: Anda yakin ingin menghapus semua {$count} data liburan? (y/n): ";
$input = trim(fgets(STDIN));

if (strtolower($input) !== 'y') {
    echo "❌ Dibatalkan\n\n";
    exit;
}

echo "\n🔄 Menghapus data...\n";
LeaveRequest::truncate();

echo "✅ Semua data liburan berhasil dihapus!\n\n";

echo "📋 Data setelah penghapusan:\n";
$newCount = LeaveRequest::count();
echo "   Total data liburan: {$newCount}\n\n";

echo "==== SELESAI ====\n\n";
