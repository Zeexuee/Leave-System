# WhatsApp Integration Setup

**SUPER GAMPANG - Hanya pakai Fonnte**

Fonnte adalah WhatsApp API paling mudah untuk Indonesia. Setup hanya 5 menit!

## Setup Fonnte

1. **Buka**: https://fonnte.com
2. **Klik**: Daftar/Register
3. **Verifikasi**: Dengan nomor WhatsApp kamu
4. **Copy Token**: Dari dashboard
5. **Paste di `.env`**:
   ```
   WHATSAPP_FONNTE_TOKEN=token_kamu_disini
   ```
6. **SELESAI!** ✅

## Gimana Kerjanya?

Ketika admin approve/reject cuti:
1. Sistem ambil nomor telepon karyawan dari database
2. Buat pesan otomatis
3. Kirim via Fonnte ke WhatsApp karyawan
4. Catat log berhasil/gagal

### Format Pesan Approval
```
Halo Budi,

Permohonan Cuti Bulanan Anda telah disetujui! ✓

Periode: 22-01-2026 s/d 23-01-2026
Durasi: 2 hari

Terimakasih.
```

### Format Pesan Reject
```
Halo Budi,

Sayangnya, permohonan cuti Anda ditolak.

Alasan: Sudah ada cuti di bulan ini

Silakan hubungi HR untuk informasi lebih lanjut.
```

## Syarat Nomor Telepon

Nomor karyawan bisa dalam format apapun - sistem otomatis konversi:
- `08123456789` (lokal) → `628123456789`
- `+628123456789` → `628123456789`
- `628123456789` → `628123456789`

Semuanya bisa! 🎉

## Testing

Via Tinker:
```bash
php artisan tinker
>>> $user = App\Models\User::find(1);
>>> $leave = App\Models\LeaveRequest::find(1);
>>> App\Services\WhatsAppService::sendApprovalNotification($user, $leave);
```

## Troubleshooting

### Pesan gak terkirim?

1. **Cek nomor telepon:**
   ```bash
   php artisan tinker
   >>> App\Models\User::find(1)->phone_number
   ```

2. **Cek log:**
   ```bash
   tail -f storage/logs/laravel.log
   ```

3. **Cek token di Fonnte:**
   - Pastikan token sudah dicopy dengan benar
   - Pastikan di `.env` (bukan `.env.example`)

### Error "Unauthorized"?
- Token salah atau belum dicopy
- Cek di https://fonnte.com dashboard

## Paket Fonnte

**Free:**
- 20 pesan/bulan
- Perfect untuk testing

**Paid:**
- Unlimited messages
- Email support
- Customer support 24/7

---


