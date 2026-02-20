# Database Fix - README

## 📋 Daftar Masalah yang Diperbaiki

### 1. ✅ **Standardisasi Status Pembayaran**
- Mengubah nilai kosong `''` menjadi `'menunggu'`
- Menetapkan status_pembayaran sebagai ENUM yang valid

### 2. ✅ **Hapus Duplikasi Data**
- Menghapus review duplikat (ID 2 dan 3 identik)
- Menambahkan unique constraint untuk mencegah duplikasi di masa depan

### 3. ✅ **Cleanup Field Tidak Terpakai**
- Menghapus kolom `jumlah` di tabel `menu_bahan`
- Hanya menggunakan `jumlah_dibutuhkan`

### 4. ✅ **Optimasi Performa**
- Menambahkan indexes pada:
  - `pesanan.tanggal_pesan`
  - `pesanan.status_pesanan`
  - `pesanan.id_pembeli`
  - `pesanan.id_penjual`
  - `notifications.status`
  - `notifications.id_pengguna`
  - `menu.status_tersedia`
  - `keranjang.id_pembeli`

### 5. ✅ **Security Enhancement**
- Upgrade password dari MD5 ke bcrypt
- Password default setelah migration:
  - `admin@example.com` → `admin123`
  - `pembeli@example.com` → `123456`
  - `penjual@example.com` → `123456`
  - `admin@fleetlogistic.com` → `admin123456`

### 6. ✅ **Timestamps**
- Menambahkan `created_at` dan `updated_at` ke:
  - `kategori_menu`
  - `keranjang`

### 7. ✅ **Data Integrity**
- Menambahkan unique constraint untuk mencegah duplikasi review

---

## 🚀 Cara Menjalankan

### Opsi 1: Menggunakan Migration (Recommended)
```bash
# Jalankan migration
php spark migrate

# Jika ada masalah, rollback dengan:
php spark migrate:rollback
```

### Opsi 2: Menggunakan SQL Script Langsung
1. **Backup database terlebih dahulu!**
   ```sql
   mysqldump -u root -p order_makanan > backup_order_makanan.sql
   ```

2. Jalankan di phpMyAdmin atau MySQL client:
   ```bash
   mysql -u root -p order_makanan < database_fix.sql
   ```

---

## ⚠️ PENTING - Sebelum Menjalankan

1. **BACKUP DATABASE TERLEBIH DAHULU**
   ```bash
   # Via command line
   mysqldump -u root -p order_makanan > backup_$(date +%Y%m%d_%H%M%S).sql
   
   # Atau export dari phpMyAdmin
   ```

2. **Update Kode Aplikasi** - Sesuaikan kode yang menggunakan MD5:

---

## 📝 Update Kode yang Diperlukan

Setelah migration, update file-file berikut:

### 1. Update Auth.php untuk bcrypt
File: `app/Controllers/Auth.php`

Ubah dari:
```php
if (md5($password) === $user['password']) {
    // login success
}
```

Menjadi:
```php
if (password_verify($password, $user['password'])) {
    // login success
}
```

### 2. Update Register/Create User
Ubah dari:
```php
'password' => md5($password)
```

Menjadi:
```php
'password' => password_hash($password, PASSWORD_BCRYPT)
```

---

## 🧪 Testing Setelah Migration

1. **Test Login**
   - Admin: `admin@example.com` / `admin123`
   - Pembeli: `pembeli@example.com` / `123456`
   - Penjual: `penjual@example.com` / `123456`

2. **Test Query Performance**
   ```sql
   EXPLAIN SELECT * FROM pesanan WHERE status_pesanan = 'diproses';
   EXPLAIN SELECT * FROM pesanan WHERE id_pembeli = 6 ORDER BY tanggal_pesan DESC;
   ```

3. **Verifikasi Struktur**
   ```sql
   DESCRIBE pesanan;
   DESCRIBE menu_bahan;
   DESCRIBE review;
   SHOW INDEX FROM pesanan;
   ```

---

## 📊 Expected Results

### Before:
- ❌ Status pembayaran kosong `''`
- ❌ Review duplikat
- ❌ Password MD5 (insecure)
- ❌ Slow queries (no indexes)
- ❌ Kolom tidak terpakai

### After:
- ✅ Status pembayaran valid
- ✅ No duplicate reviews
- ✅ Password bcrypt (secure)
- ✅ Fast queries (indexed)
- ✅ Clean database structure

---

## 🔄 Rollback Plan

Jika ada masalah:

### Via Migration:
```bash
php spark migrate:rollback
```

### Via SQL Backup:
```bash
mysql -u root -p order_makanan < backup_order_makanan.sql
```

---

## 📞 Support

Jika ada pertanyaan atau masalah:
1. Check logs: `writable/logs/`
2. Check migration status: `php spark migrate:status`
3. Restore dari backup jika diperlukan

---

**Created:** 2026-01-14  
**Version:** 1.0.0  
**Status:** Ready for Production
