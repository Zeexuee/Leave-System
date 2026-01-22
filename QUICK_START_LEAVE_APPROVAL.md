# 🎯 QUICK START: Leave Request Approval System

## Apa yang Baru?

Sekarang ketika admin **menerima (approve)** ajuan cuti, sistem otomatis **update data karyawan**:

### Cuti Bulanan ✓
```
Sebelum: leave_quota_used_this_month = 0
Sesudah: leave_quota_used_this_month = 1
→ Kuota bulanan dikurangi
```

### Cuti Tambahan ✓
```
Sebelum: leave_balance = 12
Sesudah: leave_balance = 9 (untuk 3 hari)
→ Kuota tahunan dikurangi
```

### Last Leave Date ✓
```
Selalu diupdate ke hari ini saat approve
```

## Cara Pakai

### 1. Admin Buka Halaman Approval
```
URL: /admin/leave-requests
atau: Dashboard > Admin > Review Pengajuan Cuti
```

### 2. Lihat Informasi Kuota (Box Biru)
```
📊 Informasi Kuota Cuti Karyawan
- Kuota Bulanan Tersisa: 1 hari
- Kuota Tahunan: 12 hari
- Diminta: 1 hari
```

### 3. Approve atau Reject
```
Tombol Terima → Approve + Update Data
Tombol Tolak  → Reject + Simpan Alasan
```

## File-File Penting

| File | Fungsi |
|------|--------|
| `app/Http/Controllers/AdminLeaveRequestController.php` | Logic approval & update |
| `resources/views/admin/leave_requests.blade.php` | UI halaman admin |
| `routes/web.php` | Routes untuk approval |
| `DOKUMENTASI_UPDATE_LEAVE_APPROVAL.md` | Dokumentasi lengkap |
| `tests/Feature/AdminLeaveRequestApprovalTest.php` | Unit tests |

## Logika Detail

### Proses Approval

```
1. Admin klik "Terima"
   ↓
2. System cek:
   - Request exists?
   - User exists?
   - Kuota cukup?
   ↓
3. Update leave_request:
   status = 'terjadwal'
   ↓
4. Update user data:
   - Untuk monthly: leave_quota_used_this_month ++
   - Untuk additional: leave_balance -= days_count
   - Selalu: last_leave_date = today
   ↓
5. Show success message
```

## Data yang Diupdate

### Table: users
```sql
UPDATE users SET
  leave_quota_used_this_month = leave_quota_used_this_month + ?,
  -- OR --
  leave_balance = leave_balance - ?,
  -- ALWAYS --
  last_leave_date = NOW()
WHERE id = ?
```

### Table: leave_requests
```sql
UPDATE leave_requests SET
  status = 'terjadwal'
WHERE id = ?
```

## Validasi

✓ Hanya admin yang bisa approve/reject
✓ Kuota harus cukup sebelum approve
✓ Request harus valid (pending/pending_admin)
✓ User harus terdaftar
✓ Rejection reason wajib diisi (max 500 karakter)

## Contoh Hasil

### Monthly Leave Approved
```
BEFORE:
- Status: pending
- User leave_quota_used_this_month: 0

AFTER:
- Status: terjadwal
- User leave_quota_used_this_month: 1
- User last_leave_date: 2026-01-22
```

### Additional Leave Approved
```
BEFORE:
- Status: pending_admin
- User leave_balance: 12

AFTER:
- Status: terjadwal
- User leave_balance: 9 (3 hari diambil)
- User last_leave_date: 2026-01-22
```

## Testing

### Manual Testing
1. Login as admin
2. Go to /admin/leave-requests
3. Click "Terima" button
4. Verify data updated in Employees page

### Auto Testing
```bash
php artisan test tests/Feature/AdminLeaveRequestApprovalTest.php
```

## Troubleshooting

**Routes tidak kebaca?**
```bash
php artisan route:cache --clear
```

**Syntax error?**
```bash
php -l app/Http/Controllers/AdminLeaveRequestController.php
```

**Database tidak update?**
- Check: leave_quota_current_month exists?
- Check: leave_balance exists?
- Check: Kuota cukup?

## Dokumentasi Lengkap

📖 Baca file ini untuk detail:
- `DOKUMENTASI_UPDATE_LEAVE_APPROVAL.md` - Dokumentasi teknis lengkap
- `CHECKLIST_IMPLEMENTASI.md` - Checklist dan skenario
- `IMPLEMENTASI_LEAVE_APPROVAL.md` - Summary implementasi

---

**Status**: ✅ PRODUCTION READY
**Last Updated**: 2026-01-22
