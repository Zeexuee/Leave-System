# Dokumentasi: Update Data Karyawan pada Approval Leave Request

## Deskripsi Fitur

Ketika admin menerima (approve) ajuan cuti bulanan atau cuti tambahan, sistem akan secara otomatis mengupdate data karyawan yang terkait. Fitur ini memastikan integritas data dan mengurangi kesalahan manual.

## Logika Update Data

### 1. **Cuti Bulanan (Monthly Leave)**
- **Status**: `pending`
- **Action saat di-approve**:
  - Kuota cuti bulanan (`leave_quota_used_this_month`) akan bertambah
  - `last_leave_date` diupdate ke hari ini
  - Validasi: Sisa kuota bulanan harus >= jumlah hari yang diminta

**Contoh:**
```
Sebelum approve:
- leave_quota_current_month = 1
- leave_quota_used_this_month = 0 (Sisa: 1 hari)
- Diminta: 1 hari

Setelah approve:
- leave_quota_used_this_month = 1 (Sisa: 0 hari)
- last_leave_date = 2026-01-22
```

### 2. **Cuti Tambahan (Additional Leave)**
- **Status**: `pending_admin`
- **Action saat di-approve**:
  - Kuota tahunan (`leave_balance`) akan berkurang
  - `last_leave_date` diupdate ke hari ini
  - Validasi: Sisa kuota tahunan harus >= jumlah hari yang diminta

**Contoh:**
```
Sebelum approve:
- leave_balance = 12 hari
- Diminta: 3 hari

Setelah approve:
- leave_balance = 9 hari
- last_leave_date = 2026-01-22
```

## File-File yang Dimodifikasi

### 1. **Controller: AdminLeaveRequestController.php**
```php
app/Http/Controllers/AdminLeaveRequestController.php
```

**Method:**
- `index()` - Menampilkan daftar leave requests untuk admin
- `approve($id)` - Approve leave request dan update user data
- `reject($id)` - Reject leave request dengan alasan

### 2. **Routes: routes/web.php**
```php
Route::middleware(['admin'])->group(function () {
    Route::get('/admin/leave-requests', [AdminLeaveRequestController::class, 'index']);
    Route::post('/admin/leave-requests/{id}/approve', [AdminLeaveRequestController::class, 'approve']);
    Route::post('/admin/leave-requests/{id}/reject', [AdminLeaveRequestController::class, 'reject']);
});
```

### 3. **View: resources/views/admin/leave_requests.blade.php**
Menampilkan informasi kuota cuti karyawan yang akan diupdate saat approval:
- Kuota bulanan tersisa
- Kuota tahunan (leave balance)
- Jumlah hari yang diminta
- Notifikasi tentang update yang akan terjadi

## Database Fields yang Diupdate

| Field | Tipe | Deskripsi |
|-------|------|-----------|
| `leave_quota_used_this_month` | Integer | Kuota bulanan yang sudah digunakan |
| `leave_balance` | Integer | Sisa kuota tahunan |
| `last_leave_date` | Date | Tanggal terakhir mengambil leave |

## Flow Diagram

```
Admin buka halaman admin/leave-requests
         ↓
Lihat daftar pending requests
         ↓
Klik tombol "Terima" → approve()
         ↓
✓ Update leave_request status → 'terjadwal'
✓ Check tipe cuti (monthly / additional)
✓ Validasi kuota cukup
✓ Update user data (quota/balance)
✓ Update last_leave_date
         ↓
Return dengan success message
         ↓
Halaman refresh dengan status updated
```

## Validasi & Error Handling

### Validasi Approval:
1. **Kuota Monthly**: Sisa kuota >= hari yang diminta
2. **Kuota Tahunan**: Leave balance >= hari yang diminta
3. Jika kuota tidak cukup, approval tidak jadi dilakukan tapi request tetap berubah status

### Untuk Rejection:
- Alasan penolakan wajib diisi (max 500 karakter)
- Disimpan di field `rejection_reason`
- Tidak ada update pada user data

## Cara Menggunakan

### 1. Admin Approve Leave Request
```
1. Login sebagai admin
2. Buka menu Admin → Review Pengajuan Cuti
3. Lihat informasi kuota di box biru (Employee Leave Quota Info)
4. Klik tombol "✓ Terima" untuk approve
5. Sistem otomatis update data karyawan
6. Lihat success message
```

### 2. Admin Reject Leave Request
```
1. Login sebagai admin
2. Buka menu Admin → Review Pengajuan Cuti
3. Klik tombol "✕ Tolak"
4. Isi alasan penolakan
5. Klik "Tolak" untuk confirm
6. Status berubah ke 'rejected'
```

## Testing Checklist

- [ ] Cuti bulanan di-approve → `leave_quota_used_this_month` bertambah
- [ ] Cuti tambahan di-approve → `leave_balance` berkurang
- [ ] `last_leave_date` diupdate saat approve
- [ ] Kuota yang tidak cukup ditangani dengan baik
- [ ] Rejection reason tersimpan dengan benar
- [ ] Admin panel menampilkan info kuota dengan benar
- [ ] Status di-update dari pending/pending_admin menjadi terjadwal
- [ ] Database konsisten setelah approval

## Integrasi dengan Feature Lain

- **Dashboard Calendar**: Menampilkan leave yang `status = 'terjadwal'`
- **Employee Monitoring**: Bisa lihat `leave_quota_used_this_month` dan `leave_balance`
- **Attendance System**: Bisa validasi apakah karyawan sedang cuti

## Future Enhancement

1. Tambah notifikasi email ke karyawan saat approve/reject
2. Audit log untuk tracking siapa yang approve/reject
3. Automatic balance calculation per tahun
4. Leave balance rollover policy
5. Export report untuk finance/HR
