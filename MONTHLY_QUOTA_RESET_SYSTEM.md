# 📅 MONTHLY LEAVE QUOTA RESET SYSTEM

## Overview
Sistem ini memastikan bahwa setiap awal bulan, semua jatah cuti bulanan (`leave_quota_used_this_month`) direset ke 0 secara otomatis.

## Komponen

### 1. Command: `ResetMonthlyLeaveQuota`
**File**: `app/Console/Commands/ResetMonthlyLeaveQuota.php`

Fungsi:
- Update semua karyawan dengan `leave_quota_used_this_month = 0`
- Dapat dijalankan manual atau via scheduler

Cara menjalankan manual:
```bash
php artisan leave:reset-monthly-quota
```

Output:
```
✅ Successfully reset monthly leave quota for 15 employees
```

### 2. Scheduler (Kernel)
**File**: `app/Console/Kernel.php`

Konfigurasi:
```php
$schedule->command('leave:reset-monthly-quota')
    ->monthlyOn(1, '00:00')
    ->description('Reset monthly leave quota for all employees');
```

Jadwal: **1 Januari pukul 00:00 setiap bulannya**

## Setup untuk Production

### Langkah 1: Pastikan Command Terdaftar
Command sudah otomatis terdaftar karena ada di `app/Console/Commands/`

Verifikasi:
```bash
php artisan list
```
Cari `leave:reset-monthly-quota` di output

### Langkah 2: Setup Cron Job
Tambahkan ke crontab server:
```bash
crontab -e
```

Tambahkan baris ini:
```
* * * * * cd /path/to/absen && php artisan schedule:run >> /dev/null 2>&1
```

**Penjelasan cron:**
- `* * * * *` = Setiap menit
- `cd /path/to/absen` = Masuk ke direktori project
- `php artisan schedule:run` = Jalankan scheduler Laravel
- `>> /dev/null 2>&1` = Abaikan output

### Langkah 3: Verifikasi Setup
```bash
# Test command secara manual
php artisan leave:reset-monthly-quota

# Test scheduler
php artisan schedule:work
```

## Workflow Otomatis

```
📅 SETIAP BULAN:
  
  1 Januari 00:00 → Scheduler mendeteksi waktu
                 ↓
         Laravel mencek schedule
                 ↓
    Jalankan: leave:reset-monthly-quota
                 ↓
    UPDATE users SET leave_quota_used_this_month = 0
                 ↓
  ✅ Semua karyawan quota-nya direset ke 1 hari
```

## Data Flow

```
leave_quota_used_this_month (Monthly Leave)
│
├─ Awal Bulan: 0
│  └─ Karyawan bisa ambil 1 hari cuti bulanan
│
├─ Admin approve cuti bulanan:
│  └─ leave_quota_used_this_month += 1
│
└─ 1 Bulan kemudian (awal bulan berikutnya):
   └─ Scheduler reset ke 0 OTOMATIS
      └─ Karyawan bisa ambil 1 hari lagi
```

## Testing

Jalankan test script:
```bash
php test_reset_quota.php
```

Output akan menunjukkan:
1. Status quota SEBELUM reset
2. Simulasi penggunaan quota
3. Hasil SETELAH reset command dijalankan

## Monitoring

Untuk monitoring kapan command terakhir dijalankan, cek:
```bash
# Linux/Mac
tail -f /var/log/syslog | grep artisan

# Or check Laravel logs
tail -f storage/logs/laravel.log
```

## Troubleshooting

### Scheduler tidak berjalan?
✅ Solusi: Pastikan cron job sudah disetup dengan benar

Verifikasi cron:
```bash
# List cron jobs
crontab -l

# Check if cron running
pgrep cron

# Manual test
php artisan schedule:work
```

### Command error?
✅ Verifikasi:
```bash
# Pastikan command terdaftar
php artisan list | grep leave:reset-monthly-quota

# Jalankan dengan verbose
php artisan leave:reset-monthly-quota --verbose
```

### Database tidak berubah?
✅ Debug:
```php
// Di Tinker
php artisan tinker

>>> User::first()->leave_quota_used_this_month
=> 0

>>> User::update(['leave_quota_used_this_month' => 1])
>>> User::first()->leave_quota_used_this_month
=> 1
```

## Features

✅ **Otomatis**: Berjalan setiap bulan tanpa intervensi manual
✅ **Reliable**: Menggunakan Laravel Scheduler yang proven
✅ **Flexible**: Bisa dijalankan manual kapan saja
✅ **Logged**: Dapat di-monitor via log file
✅ **Simple**: Hanya 1 SQL update statement

## Catatan Penting

1. **Timezone**: Pastikan server timezone sudah benar
   ```bash
   date
   ```

2. **Leave Balance vs Monthly Quota**:
   - `leave_quota_used_this_month` → Reset setiap bulan ✅
   - `leave_balance` (annual) → Reset setahun sekali (manual diimplementasikan nanti)

3. **Cuti yang sudah diambil**:
   - Tidak akan dihapus dari `LeaveRequest` table
   - Hanya counter yang direset

## Rencana Ke Depan

- [ ] Setup yearly reset untuk `leave_balance`
- [ ] Add logging ke database untuk audit trail
- [ ] Email notification sebelum reset
- [ ] Admin dashboard untuk monitoring reset history
