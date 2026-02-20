# ⚠️ FIX ERROR: Undefined array key "code"

## 🔍 Penyebab Error
Database Anda masih menggunakan struktur tabel lama (`voucher`) dengan kolom `nama_voucher`, sedangkan kode yang baru mengharapkan struktur `vouchers` dengan kolom `name`, `code`, dll.

---

## ✅ Solusi (Pilih Salah Satu)

### **Opsi 1: Update Database (RECOMMENDED)** ✨

Jalankan file migration SQL yang sudah disediakan:

```bash
# Buka terminal/command prompt
cd d:\laragon\www\fleet-logistic

# Jalankan migration
mysql -u root -p fleet_logistic < migrate_voucher_to_new_structure.sql
```

**Atau via PHPMyAdmin:**
1. Buka PHPMyAdmin
2. Pilih database `fleet_logistic`
3. Klik tab "SQL"
4. Copy-paste isi file `migrate_voucher_to_new_structure.sql`
5. Klik "Go" / "Jalankan"

---

### **Opsi 2: Quick Fix via Laragon** 🚀

1. **Buka Laragon**
2. Klik kanan → **MySQL** → **MySQL Console**
3. Paste perintah berikut:

```sql
-- Masuk ke database
USE fleet_logistic;

-- Backup data lama (opsional)
CREATE TABLE IF NOT EXISTS voucher_backup AS SELECT * FROM voucher;

-- Hapus tabel lama
DROP TABLE IF EXISTS voucher_user;
DROP TABLE IF EXISTS voucher;

-- Buat tabel baru
CREATE TABLE vouchers (
  id int NOT NULL AUTO_INCREMENT,
  name varchar(100) NOT NULL,
  code varchar(20) NOT NULL,
  description text,
  discount_type enum('percent','fixed') NOT NULL DEFAULT 'percent',
  discount_value decimal(10,2) NOT NULL DEFAULT '0.00',
  max_discount decimal(10,2) DEFAULT NULL,
  min_purchase decimal(10,2) NOT NULL DEFAULT '0.00',
  start_date datetime NOT NULL,
  end_date datetime NOT NULL,
  status enum('active','inactive') NOT NULL DEFAULT 'active',
  usage_limit int DEFAULT NULL,
  used_count int NOT NULL DEFAULT '0',
  created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY unique_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE voucher_user (
  id int NOT NULL AUTO_INCREMENT,
  voucher_id int NOT NULL,
  user_id int NOT NULL,
  order_id int DEFAULT NULL,
  used_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  discount_amount decimal(10,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (id),
  KEY idx_voucher_user (voucher_id,user_id),
  CONSTRAINT fk_voucher_user_voucher FOREIGN KEY (voucher_id) REFERENCES vouchers (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample data
INSERT INTO vouchers (name, code, description, discount_type, discount_value, max_discount, min_purchase, start_date, end_date, status, usage_limit) VALUES
('Diskon Selamat Datang', 'WELCOME10', 'Diskon 10% untuk pembelian pertama', 'percent', 10.00, 25000.00, 50000.00, '2026-02-01 00:00:00', '2026-12-31 23:59:59', 'active', 1000),
('Hemat Belanja', 'HEMAT15', 'Hemat 15% untuk pembelian minimal Rp 100.000', 'percent', 15.00, 50000.00, 100000.00, '2026-02-01 00:00:00', '2026-06-30 23:59:59', 'active', 500),
('Gratis Ongkir', 'GRATIS20K', 'Gratis Rp 20.000', 'fixed', 20000.00, NULL, 75000.00, '2026-02-01 00:00:00', '2026-03-31 23:59:59', 'active', 200);

-- Cek hasil
SELECT * FROM vouchers;
```

4. Tekan **Enter**
5. Selesai!

---

## 🧪 Verifikasi

Setelah menjalankan migration, cek apakah berhasil:

```sql
-- Cek struktur tabel
DESCRIBE vouchers;

-- Cek data
SELECT id, name, code, discount_type, min_purchase FROM vouchers;
```

**Output yang diharapkan:**
```
+----------------+------------------+
| Field          | Type             |
+----------------+------------------+
| id             | int              |
| name           | varchar(100)     |
| code           | varchar(20)      | ✅ HARUS ADA!
| description    | text             |
| discount_type  | enum(...)        |
| ...            | ...              |
+----------------+------------------+
```

---

## 🎯 Test Aplikasi

1. **Refresh browser** (Ctrl + F5)
2. Login sebagai **admin**
3. Klik menu **"Manajemen Voucher"** di sidebar
4. URL: `http://localhost/fleet-logistic/admin/voucher`

**Jika berhasil, Anda akan melihat:**
- ✅ Daftar voucher tanpa error
- ✅ Kolom "Nama & Kode" terisi dengan benar
- ✅ Tombol "Tambah Voucher" berfungsi

---

## ❓ Troubleshooting

### Error masih muncul setelah migration?

**1. Clear cache CodeIgniter:**
```bash
# Hapus folder cache
rmdir /s /q writable\cache
rmdir /s /q writable\debugbar
```

**2. Restart web server:**
- Buka Laragon → Klik "Stop All"
- Klik "Start All"

**3. Hard refresh browser:**
- Chrome/Edge: `Ctrl + Shift + R`
- Firefox: `Ctrl + F5`

### Muncul error "Table 'vouchers' doesn't exist"?

Berarti migration belum dijalankan. Ulangi langkah di atas.

### Data voucher lama hilang?

Cek table backup:
```sql
SELECT * FROM voucher_backup;
```

Restore jika perlu (uncomment bagian migrasi di file SQL).

---

## 📞 Butuh Bantuan?

Jika masih error, screenshoot:
1. Error message lengkap
2. Hasil query `DESCRIBE vouchers;`
3. Hasil query `SELECT * FROM vouchers LIMIT 1;`

---

**Status Setelah Fix**: ✅ **READY TO USE**
