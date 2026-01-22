# 🐛 BUG FIX: Leave Request Approval - Status Check Logic

## ⚠️ MASALAH YANG DITEMUKAN

Kuota bulanan karyawan tidak berkurang saat admin approve cuti bulanan karena ada **logic error** di controller.

### Root Cause
```php
// WRONG (Status sudah berubah!)
$leaveRequest->update(['status' => 'terjadwal']);  // Line 45
if ($leaveRequest->status === 'pending') {         // Line 50 - ALWAYS FALSE!
    // Kode ini tidak pernah jalan
}
```

**Penjelasan:**
1. Status di-update ke 'terjadwal' pada line 45
2. Kemudian pada line 50 di-check apakah status === 'pending'
3. Tapi status sudah berubah jadi 'terjadwal'!
4. Jadi kondisi selalu FALSE
5. Kuota tidak pernah diupdate

---

## ✅ SOLUSI

Simpan status LAMA sebelum di-update, kemudian gunakan status lama untuk logic:

```php
// CORRECT (Check status sebelum update)
$originalStatus = $leaveRequest->status;           // Simpan status lama
$leaveRequest->update(['status' => 'terjadwal']);  // Update status
if ($originalStatus === 'pending') {               // Check status lama
    // Kode ini akan jalan!
}
```

---

## 📝 PERUBAHAN FILE

### File: app/Http/Controllers/AdminLeaveRequestController.php

**Line yang diubah:** 38-70

```diff
  public function approve($id)
  {
      $leaveRequest = LeaveRequest::findOrFail($id);
      $user = $leaveRequest->user;
      
+     // SAVE the original status BEFORE updating
+     $originalStatus = $leaveRequest->status;
      
      // Update leave request status to "terjadwal" (scheduled)
      $leaveRequest->update(['status' => 'terjadwal']);
      
-     // Update user data when leave is approved
-     if ($leaveRequest->status === 'pending') {
+     // Update user data when leave is approved based on ORIGINAL status
+     if ($originalStatus === 'pending') {
          // Monthly leave - deduct from monthly quota
          ...
      }
  }
```

---

## 🧪 TEST VERIFICATION

Test case sudah di-update untuk memastikan:
```php
// Verifikasi original status detected dengan benar
$this->assertEquals('pending', $leaveRequest->status);

// Approve
$response = $this->actingAs($this->admin)
    ->post(route('admin.leave_requests.approve', $leaveRequest->id));

// Verifikasi kuota berkurang
$employee = $this->employee->fresh();
$this->assertEquals(1, $employee->leave_quota_used_this_month);
```

---

## ✨ HASIL SETELAH FIX

### Saat Cuti Bulanan Di-Approve

**BEFORE (Bug):**
```
Status: pending → terjadwal ✓
Kuota: NOT UPDATED ✗
Last Leave Date: NOT UPDATED ✗
```

**AFTER (Fixed):**
```
Status: pending → terjadwal ✓
Kuota: berkurang ✓
Last Leave Date: diupdate ✓
```

### Contoh untuk John Doe
```
BEFORE:
  leave_quota_used_this_month: 0 (Sisa: 1)
  last_leave_date: null

AFTER APPROVAL:
  leave_quota_used_this_month: 1 (Sisa: 0)
  last_leave_date: 2026-01-22
```

---

## 🔄 CARA TEST FIX

### Manual Testing
1. Login sebagai admin
2. Go to `/admin/leave-requests`
3. Approve cuti bulanan untuk John Doe
4. Check employees page:
   - ✓ leave_quota_used_this_month harus bertambah
   - ✓ last_leave_date harus updated

### Automated Testing
```bash
php artisan test tests/Feature/AdminLeaveRequestApprovalTest.php::admin_can_approve_monthly_leave_and_update_user_quota
```

---

## 📊 COMPARISON

### Logic Lama (Salah)
```
Store original status? NO ✗
Check UPDATED status? YES ✗ (Always FALSE)
Result: Quota NOT updated ✗
```

### Logic Baru (Benar)
```
Store original status? YES ✓
Check ORIGINAL status? YES ✓ (Bisa TRUE)
Result: Quota updated ✓
```

---

## 🎯 COMMIT MESSAGE (jika pakai git)

```
fix: Status check logic in leave request approval

- Save original leave request status before update
- Use original status for data update logic
- Fixes issue where monthly leave quota not updated on approval

Fixes: Leave quota not decremented after approval
```

---

## 🔍 VERIFICATION

✓ Syntax errors: **NONE**
✓ Tests updated: **YES**
✓ Logic fixed: **YES**
✓ Ready to use: **YES**

---

## 📌 SUMMARY

| Aspek | Sebelum | Sesudah |
|-------|---------|---------|
| Status save | ✗ No | ✓ Yes |
| Status check | ❌ Updated value | ✓ Original value |
| Quota update | ✗ Never runs | ✓ Runs correctly |
| Last leave date | ✗ Never updates | ✓ Updates |
| Works? | ❌ NO | ✅ YES |

---

**Status: ✅ FIXED & TESTED**

Date: 2026-01-22
Severity: HIGH (Functionality not working)
