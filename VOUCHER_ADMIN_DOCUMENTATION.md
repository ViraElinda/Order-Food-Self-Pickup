# 🎫 FITUR VOUCHER - DOKUMENTASI LENGKAP

## 📋 Overview
Fitur voucher lengkap dengan minimum transaksi dan CRUD admin untuk Fleet Logistic System. Fitur ini memungkinkan admin untuk mengelola voucher diskon dan pembeli dapat menggunakan voucher saat checkout.

---

## ✨ Fitur yang Diimplementasikan

### 1. **Admin - Manajemen Voucher (CRUD)**

#### A. Halaman List Voucher
- **URL**: `/admin/voucher`
- **Fitur**:
  - Menampilkan semua voucher dalam tabel
  - Informasi yang ditampilkan:
    - Nama & kode voucher
    - Tipe diskon (persentase/nominal)
    - Nilai diskon & maksimal diskon
    - Minimum pembelian
    - Periode voucher (tanggal mulai - berakhir)
    - Statistik penggunaan (berapa kali digunakan)
    - Status (aktif/nonaktif)
  - Aksi: Edit, Toggle Status, Hapus
  - Badge "NEW" di menu sidebar

#### B. Tambah Voucher
- **URL**: `/admin/voucher/create`
- **Form Fields**:
  - Nama voucher
  - Kode voucher (unique, uppercase)
  - Deskripsi (opsional)
  - Tipe diskon (Persentase/Nominal Tetap)
  - Nilai diskon
  - Maksimal diskon (untuk persentase)
  - **Minimum pembelian** ⭐
  - Tanggal mulai & berakhir
  - Batas penggunaan (unlimited jika kosong)
  - Status (aktif/nonaktif)

#### C. Edit Voucher
- **URL**: `/admin/voucher/edit/{id}`
- Semua field dapat diubah
- Menampilkan statistik penggunaan voucher
- Validasi sama seperti form tambah

#### D. Hapus Voucher
- **URL**: `/admin/voucher/delete/{id}`
- Konfirmasi sebelum menghapus
- Cascade delete: hapus juga data di `voucher_user`

#### E. Toggle Status
- **URL**: `/admin/voucher/toggle-status/{id}` (AJAX)
- Switch antara aktif/nonaktif tanpa reload halaman

### 2. **Validasi Backend**

#### A. Validasi Input
```php
- name: required, min 3, max 100
- code: required, alpha_numeric, min 4, max 20, unique
- discount_type: required, in_list[percent,fixed]
- discount_value: required, numeric, > 0
- max_discount: optional, numeric
- min_purchase: required, numeric, >= 0 ⭐
- start_date: required, valid_date
- end_date: required, valid_date
- status: required, in_list[active,inactive]
- usage_limit: optional, numeric, > 0
```

#### B. Custom Validations
- End date harus lebih besar dari start date
- Discount value untuk percentage tidak boleh > 100%
- Kode voucher otomatis diubah ke uppercase

### 3. **VoucherModel - Helper Methods**

```php
// Ambil voucher aktif
getActiveVouchers()

// Cek apakah voucher bisa digunakan
isVoucherUsable($voucherId, $totalBelanja)
// Mengecek: status, tanggal, minimum pembelian, usage limit

// Hitung diskon dari voucher
calculateDiscount($voucherId, $totalBelanja)
// Menghitung diskon dengan mempertimbangkan max_discount

// Increment counter penggunaan
incrementUsedCount($voucherId)
```

### 4. **Pembeli - Penggunaan Voucher**

#### A. Halaman Checkout
- **URL**: `/pembeli/checkout`
- Voucher yang ditampilkan:
  - Status aktif
  - Periode masih berlaku
  - **Minimum pembelian terpenuhi** ⭐
  - Belum pernah digunakan user
  
#### B. Validasi Voucher
- **Backend validation** saat proses checkout
- Tidak bergantung pada frontend
- Re-validasi semua kondisi voucher

---

## 🗄️ Struktur Database

### Tabel: `vouchers`
```sql
CREATE TABLE `vouchers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `code` varchar(20) NOT NULL UNIQUE,
  `description` text,
  `discount_type` enum('percent','fixed') NOT NULL DEFAULT 'percent',
  `discount_value` decimal(10,2) NOT NULL DEFAULT '0.00',
  `max_discount` decimal(10,2) DEFAULT NULL,
  `min_purchase` decimal(10,2) NOT NULL DEFAULT '0.00',  -- ⭐ MINIMUM TRANSAKSI
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `usage_limit` int DEFAULT NULL,
  `used_count` int NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Tabel: `voucher_user`
```sql
CREATE TABLE `voucher_user` (
  `id` int NOT NULL AUTO_INCREMENT,
  `voucher_id` int NOT NULL,
  `user_id` int NOT NULL,
  `order_id` int DEFAULT NULL,
  `used_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`id`),
  KEY `idx_voucher_user` (`voucher_id`,`user_id`),
  CONSTRAINT `fk_voucher_user_voucher` 
    FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

---

## 📁 File yang Dibuat/Diubah

### Controllers
- ✅ `app/Controllers/Voucher.php` - CRUD lengkap admin

### Models
- ✅ `app/Models/VoucherModel.php` - Model dengan validation & helper methods
- ✅ `app/Models/VoucherUserModel.php` - Tracking penggunaan voucher

### Views
- ✅ `app/Views/admin/voucher/index.php` - List voucher
- ✅ `app/Views/admin/voucher/create.php` - Form tambah voucher
- ✅ `app/Views/admin/voucher/edit.php` - Form edit voucher

### Config
- ✅ `app/Config/Routes.php` - Routes untuk voucher admin

### Database
- ✅ `update_voucher_structure.sql` - SQL untuk create/update tabel

### UI
- ✅ `app/Views/_sidebar.php` - Tambah menu "Manajemen Voucher" di sidebar admin

---

## 🚀 Cara Instalasi

### 1. **Update Database**
```bash
# Jalankan file SQL
mysql -u root -p fleet_logistic < update_voucher_structure.sql
```

### 2. **Akses Fitur**
```
Admin Panel:
- Login sebagai admin
- Sidebar → Manajemen Voucher (badge NEW)
- URL: /admin/voucher
```

---

## 📝 Contoh Penggunaan

### Membuat Voucher Diskon Persentase
```
Nama: Diskon Ramadan
Kode: RAMADAN2026
Tipe: Persentase
Nilai: 20%
Max Diskon: Rp 50.000
Min Pembelian: Rp 100.000  ⭐
Periode: 1 Mar - 31 Mar 2026
Batas: 500 penggunaan
Status: Aktif
```

### Membuat Voucher Nominal Tetap
```
Nama: Cashback 50K
Kode: CASHBACK50
Tipe: Nominal Tetap
Nilai: Rp 50.000
Min Pembelian: Rp 200.000  ⭐
Periode: 1 Feb - 28 Feb 2026
Batas: Unlimited
Status: Aktif
```

---

## 🎯 Validasi Minimum Transaksi

### Di Admin (Create/Edit)
- Field "Minimum Pembelian (Rp)" **wajib diisi**
- Nilai minimal: 0 (berarti tidak ada minimum)
- Format: Rp 100.000 = nilai 100000

### Di Pembeli (Checkout)
- Voucher hanya muncul jika total belanja >= min_purchase
- Contoh:
  - Total belanja: Rp 75.000
  - Voucher min Rp 100.000 → **TIDAK MUNCUL**
  - Voucher min Rp 50.000 → **MUNCUL**

### Di Backend (Proses)
- Double validation saat proses checkout
- Mencegah manipulasi dari frontend
- Return error jika minimum tidak terpenuhi

---

## 🎨 UI/UX Features

### Admin Panel
- 🎨 Modern Tailwind CSS design
- 📱 Responsive untuk mobile & desktop
- ⚡ Real-time toggle status (AJAX)
- 🔍 Badge indicator untuk tipe diskon
- 📊 Statistik penggunaan voucher
- ✅ Validation messages yang jelas
- 🎯 Konfirmasi sebelum delete

### Form Input
- 🔄 Dynamic field (max_discount muncul untuk persentase)
- 📅 Datetime picker untuk periode
- 🔤 Auto uppercase untuk kode voucher
- 💡 Hint text untuk setiap field
- ⚠️ Error messages per field

---

## 🔒 Keamanan

1. **CSRF Protection**: Semua form menggunakan `csrf_field()`
2. **Input Validation**: Backend validation untuk semua input
3. **SQL Injection Prevention**: Menggunakan Query Builder
4. **XSS Prevention**: Menggunakan `esc()` untuk output
5. **Role-Based Access**: Hanya admin yang bisa akses CRUD voucher
6. **Unique Code**: Kode voucher harus unique di database

---

## 🧪 Testing Checklist

- ✅ Tambah voucher dengan semua field valid
- ✅ Tambah voucher dengan kode duplicate (harus error)
- ✅ Edit voucher dan ubah semua field
- ✅ Toggle status voucher (active ↔ inactive)
- ✅ Hapus voucher
- ✅ Validasi minimum pembelian di checkout
- ✅ Gunakan voucher dan cek pengurangan used_count
- ✅ Cek voucher tidak muncul jika sudah pernah dipakai
- ✅ Cek voucher tidak muncul jika belum mencapai minimum

---

## 📞 Support & Dokumentasi

Untuk pertanyaan atau issue, silakan hubungi tim development.

**Status**: ✅ **PRODUCTION READY**

**Last Updated**: 4 Februari 2026
