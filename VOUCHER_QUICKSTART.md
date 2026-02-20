# 🎫 QUICK START - Fitur Voucher Admin

## 🚀 Setup Cepat (5 Menit)

### 1️⃣ Update Database
```bash
# Di terminal MySQL atau PHPMyAdmin
mysql -u root -p fleet_logistic < update_voucher_structure.sql
```

Atau copy-paste isi file `update_voucher_structure.sql` ke PHPMyAdmin.

### 2️⃣ Akses Fitur

#### Sebagai Admin:
1. Login ke system sebagai admin
2. Lihat sidebar → **"Manajemen Voucher"** (ada badge NEW)
3. Klik untuk mulai kelola voucher

#### Menu yang Tersedia:
- 📋 **List Voucher** - `/admin/voucher`
- ➕ **Tambah Voucher** - `/admin/voucher/create`
- ✏️ **Edit Voucher** - `/admin/voucher/edit/{id}`
- 🗑️ **Hapus Voucher** - `/admin/voucher/delete/{id}`
- 🔄 **Toggle Status** - `/admin/voucher/toggle-status/{id}`

---

## 📋 Cara Membuat Voucher Baru

### Contoh 1: Diskon Persentase
```
✏️ Form Input:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Nama Voucher      : Diskon Lebaran 2026
Kode Voucher      : LEBARAN20
Deskripsi         : Diskon 20% spesial lebaran
Tipe Diskon       : Persentase (%)
Nilai Diskon      : 20
Maksimal Diskon   : 100000
Min Pembelian     : 150000  👈 PENTING!
Tanggal Mulai     : 2026-03-15 00:00
Tanggal Berakhir  : 2026-04-15 23:59
Batas Penggunaan  : 500
Status            : Aktif
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
```

### Contoh 2: Nominal Tetap
```
✏️ Form Input:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Nama Voucher      : Gratis Ongkir
Kode Voucher      : GRATISONGKIR
Deskripsi         : Gratis ongkir Rp 25.000
Tipe Diskon       : Nominal Tetap (Rp)
Nilai Diskon      : 25000
Maksimal Diskon   : (kosongkan)
Min Pembelian     : 100000  👈 PENTING!
Tanggal Mulai     : 2026-02-01 00:00
Tanggal Berakhir  : 2026-12-31 23:59
Batas Penggunaan  : (kosongkan = unlimited)
Status            : Aktif
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
```

---

## ⚙️ Field Penting

### 🔑 Kode Voucher
- Harus **unik** (tidak boleh sama dengan voucher lain)
- Hanya huruf dan angka (A-Z, 0-9)
- Otomatis diubah ke UPPERCASE
- Min 4, Max 20 karakter

### 💰 Tipe Diskon

#### Persentase (%)
- Nilai: 1-100
- Wajib isi "Maksimal Diskon" untuk batasi potongan
- Contoh: 20% dengan max Rp 50.000

#### Nominal Tetap (Rp)
- Nilai: nominal langsung (misal 50000 = Rp 50.000)
- "Maksimal Diskon" otomatis disembunyikan
- Contoh: Rp 25.000 potongan langsung

### 🛒 **Minimum Pembelian** ⭐
**Field paling penting!**
- Total belanja pembeli harus >= nilai ini
- Jika tidak tercapai, voucher tidak muncul
- Set 0 jika tidak ada minimum

**Contoh:**
```
Min Pembelian: Rp 100.000
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Belanja Rp 75.000  → ❌ Voucher TIDAK muncul
Belanja Rp 100.000 → ✅ Voucher muncul
Belanja Rp 150.000 → ✅ Voucher muncul
```

### 📅 Periode Voucher
- **Start Date**: Kapan voucher mulai aktif
- **End Date**: Kapan voucher berakhir
- End date harus lebih besar dari start date
- Format: `YYYY-MM-DD HH:MM`

### 🎯 Batas Penggunaan
- Kosongkan = **unlimited** (tidak dibatasi)
- Isi angka = maksimal penggunaan
- Setiap kali dipakai, counter `used_count` naik
- Voucher tidak bisa dipakai jika `used_count >= usage_limit`

---

## 📊 Monitoring Voucher

### Di Halaman List
Anda bisa lihat:
- ✅ Status voucher (aktif/nonaktif)
- 📈 Penggunaan: `10 / 100` = sudah dipakai 10x dari limit 100x
- 📅 Periode berlaku
- 💵 Nilai diskon & minimum pembelian

### Toggle Status (Quick Action)
- Klik tombol "Aktifkan" atau "Nonaktifkan"
- Langsung berubah tanpa reload
- Voucher nonaktif tidak akan muncul untuk pembeli

---

## ❓ FAQ

### Q: Voucher tidak muncul saat checkout?
**A:** Cek kondisi berikut:
1. ✅ Status voucher = **Aktif**
2. ✅ Tanggal hari ini dalam periode voucher
3. ✅ Total belanja >= **Minimum Pembelian** 👈
4. ✅ User belum pernah pakai voucher ini
5. ✅ Used count < usage limit

### Q: Bagaimana cara nonaktifkan voucher cepat?
**A:** 
- Di list voucher, klik "Nonaktifkan" 
- Atau edit voucher, ubah status ke "Nonaktif"

### Q: Bisa hapus voucher yang sudah dipakai?
**A:** 
- Bisa, tapi hati-hati!
- Data penggunaan di `voucher_user` ikut terhapus (cascade)
- Lebih baik nonaktifkan saja jika hanya ingin stop

### Q: Maksimal diskon wajib diisi?
**A:**
- Untuk **Persentase**: Wajib diisi (mencegah diskon terlalu besar)
- Untuk **Nominal**: Otomatis disembunyikan (tidak perlu)

---

## 🎨 Fitur UI

### Di Halaman List
- 🔍 Filter & search (coming soon)
- 📊 Statistik penggunaan real-time
- ⚡ Quick toggle status
- 🎨 Badge untuk tipe diskon

### Di Form Create/Edit
- 💡 Hint text untuk setiap field
- 🔄 Dynamic field (max_discount muncul/hilang)
- ✅ Validasi real-time
- 📝 Error message yang jelas

---

## 🔒 Security

✅ Hanya **admin** yang bisa akses  
✅ CSRF protection di semua form  
✅ Input validation ketat  
✅ SQL injection prevention  
✅ XSS protection  

---

## 📞 Butuh Bantuan?

Baca dokumentasi lengkap di:
📄 `VOUCHER_ADMIN_DOCUMENTATION.md`

---

**Status**: ✅ READY TO USE  
**Version**: 1.0  
**Date**: 4 Februari 2026
