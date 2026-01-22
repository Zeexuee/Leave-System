# 🚀 QUICK START GUIDE - Absen System

**Last Updated**: 2026-01-22  
**Status**: ✅ Production Ready

---

## 📋 Quick Links

### Documentation
- **Full Checklist**: `FINAL_SYSTEM_CHECKLIST.md`
- **Session Summary**: `SESSION_SUMMARY_2026_01_22.md`
- **Testing Results**: `TESTING_SUMMARY_LEAVE_QUOTA.md`
- **Scheduler Setup**: `MONTHLY_QUOTA_RESET_SYSTEM.md`
- **Implementation Details**: `IMPLEMENTASI_AUTO_RESET_QUOTA_BULANAN.md`

---

## 🎯 What's Working

### ✅ Features Ready
- Employee management (9 departemen)
- Conditional password field for admin
- Leave request system (monthly + annual)
- Admin approval workflow
- Monthly quota auto-reset (via scheduler)
- Calendar visualization with tooltips
- Employee history modal
- Color-coded role badges

### ✅ Validation
- All role options working
- Password required only for admin
- Leave type correctly separates quotas
- Duplicate monthly leave detection

### ✅ Access Control
- Admin menu visible when role = 'admin' OR is_admin = 1
- Admin middleware checks both conditions
- Review Ajuan Cuti page accessible only to admin

---

## 🧪 Testing & Verification

### Quick Test Commands
```bash
# Test monthly quota reset (manual)
php artisan leave:reset-monthly-quota

# Verify all quotas reset to 0
php verify_quota_reset.php

# Test quota separation (comprehensive)
php test_quota_separation.php

# Delete test data
echo "y" | php delete_all_leave_data.php
echo "y" | php reset_all_user_data.php
```

### Expected Results
```
✅ All 6 employees' monthly quota reset to 0
✅ Monthly leave only affects leave_quota_used_this_month
✅ Additional leave only affects leave_balance
✅ Both quotas completely independent
```

---

## 📊 Leave Quota System

### Monthly Leave (Cuti Bulanan)
```
Max: 1 hari per bulan
Affects: leave_quota_used_this_month
Reset: Auto setiap 1st of month @ 00:00
Type: 'monthly'
Status: 'pending'
```

### Additional Leave (Cuti Tambahan)
```
Max: 12 hari per tahun
Affects: leave_balance
Reset: Manual (future)
Type: 'additional'
Status: 'pending_admin'
```

### Key Points
- ✅ Independent quotas
- ✅ No mixing between monthly and annual
- ✅ Approval updates quotas automatically
- ✅ Calendar shows all approved leaves

---

## 🔧 Production Setup

### Step 1: Database
```bash
php artisan migrate
```

### Step 2: Scheduler (Important!)
```bash
# Add to crontab
* * * * * cd /path/to/absen && php artisan schedule:run >> /dev/null 2>&1
```

### Step 3: Verify
```bash
# Test manual
php artisan leave:reset-monthly-quota

# Should output:
# ✅ Successfully reset monthly leave quota for X employees
```

### Step 4: Monitor
```bash
# Watch scheduler
php artisan schedule:work

# Check logs
tail -f storage/logs/laravel.log
```

---

## 👤 Role System (9 Departemen)

| Role | Display | Color |
|------|---------|-------|
| admin | Admin (Super User) | Red |
| produksi | Produksi | Blue |
| manajemen | Manajemen | Purple |
| hrd | HRD | Green |
| divisi_it | Divisi IT | Indigo |
| warehouse | Warehouse | Yellow |
| stin | STIN | Orange |
| bod | BOD | Pink |
| sales | Sales | Cyan |

---

## 🎮 User Workflows

### Employee: Ajukan Cuti Bulanan
```
1. Dashboard → Submit Cuti Bulanan
2. Pilih tanggal cuti
3. Isi alasan (optional)
4. Submit (status: pending)
5. Tunggu admin approve/reject
```

### Employee: Ajukan Cuti Tambahan
```
1. Dashboard → Submit Cuti Tambahan
2. Pilih tanggal cuti (bisa multiple days)
3. Isi alasan (optional)
4. Submit (status: pending_admin)
5. Tunggu admin approve/reject
```

### Admin: Review & Approve Cuti
```
1. Nav → Review Ajuan Cuti
2. Filter by status (pending/approved/rejected)
3. Click ajuan → View details
4. Approve/Reject
5. Auto-update karyawan quota
6. Calendar updated instantly
```

### Admin: Manage Karyawan
```
1. Nav → Data Karyawan
2. Click "Edit" or "Delete"
3. Change role/department
4. Save
5. Verify in employee list
```

---

## 🐛 Troubleshooting

### Problem: "The selected role is invalid"
**Solution**: Already fixed in this session
- Routes validation updated to support 9 roles
- If still error: Clear cache `php artisan cache:clear`

### Problem: Password field always shows
**Solution**: Refresh browser with hard refresh (Ctrl+Shift+R)
- Check browser console for JS errors
- Clear browser cache

### Problem: Review Ajuan Cuti menu not showing
**Solution**: Already fixed in this session
- Navigation updated to check `role === 'admin'`
- Middleware updated to check `role === 'admin'`
- If still not showing: Refresh page, clear cache

### Problem: Quota not resetting monthly
**Solution**: 
- Ensure cron job is set up: `crontab -l`
- Test manual: `php artisan leave:reset-monthly-quota`
- Check date/time on server: `date`

### Problem: Monthly and annual quotas mixing
**Solution**: Already verified and working correctly
- Test: `php test_quota_separation.php`
- Should show: monthly only affects monthly, annual only affects annual

---

## 📈 Monitoring

### Monitor Scheduler
```bash
php artisan schedule:work

# Output:
# Running [ResetMonthlyLeaveQuota] ...
# Finished in 0.123s
```

### Check Last Reset
```bash
# Database query
select count(*), leave_quota_used_this_month 
from users 
group by leave_quota_used_this_month;

# All should be 0 after reset
```

### View Logs
```bash
tail -f storage/logs/laravel.log | grep "reset\|quota"
```

---

## 🔐 Security Notes

✅ **Implemented**:
- Admin middleware on sensitive routes
- Input validation on all forms
- CSRF protection
- Password hashing with bcrypt
- Role-based access control

⚠️ **Important**:
- Change default 'password123' after deployment
- Use strong admin password
- Don't commit .env file

---

## 📞 Common Commands

```bash
# Cache clearing
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Database
php artisan migrate
php artisan tinker

# Reset quota (manual)
php artisan leave:reset-monthly-quota

# Scheduler test
php artisan schedule:work

# Testing
php test_quota_separation.php
php verify_quota_reset.php
```

---

## 🎯 Key Facts to Remember

1. **Monthly quota**: 1 hari/bulan, auto-reset 1st of month
2. **Annual quota**: 12 hari/year, independent dari monthly
3. **Admin only**: Role admin OR is_admin field = 1
4. **Password**: Required only for admin role
5. **Scheduler**: Needs cron job to run automatically
6. **Quotas**: Completely separated, never mix

---

## ✅ Daily Checklist

- [ ] Check calendar for leaves
- [ ] Review pending leave requests
- [ ] Approve/Reject as needed
- [ ] Monitor employee quotas
- [ ] Check scheduler running (once daily)
- [ ] No error logs (check logs if needed)

---

## 📞 Support

**If issues arise:**
1. Check relevant documentation file
2. Review test scripts results
3. Verify database data
4. Clear cache
5. Restart server/scheduler

---

## 🚀 Status

```
╔═══════════════════════════════════════════╗
║  SYSTEM STATUS: ✅ PRODUCTION READY      ║
║  ─────────────────────────────────────── ║
║  All Features: ✅ Working                 ║
║  All Tests: ✅ Passed                     ║
║  All Docs: ✅ Complete                    ║
║  Security: ✅ Implemented                 ║
║  Setup: Ready (just add cron job)         ║
╚═══════════════════════════════════════════╝
```

---

**Last Check**: 2026-01-22  
**Next Review**: 2026-02-01 (First monthly reset)
