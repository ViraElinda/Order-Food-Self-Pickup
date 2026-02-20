# VOUCHER TABLE FIX - README

## Masalah
Error `Table 'order_makanan.voucher' doesn't exist` terjadi karena tabel voucher belum dibuat di database.

## Solusi yang Diterapkan

### 1. Error Handling di Controller
Menambahkan try-catch di `app/Controllers/Checkout.php` untuk menangani kasus ketika tabel voucher belum ada:

```php
try {
    $voucherModel = new VoucherModel();
    // ... voucher logic
} catch (\Exception $e) {
    // Tabel voucher belum ada, set voucher kosong
    $voucherTersedia = [];
    log_message('warning', 'Voucher table not found: ' . $e->getMessage());
}
```

### 2. Fallback untuk Fitur Voucher
- Aplikasi tetap berjalan normal meski tabel voucher belum ada
- Fitur voucher akan dinonaktifkan sementara
- Tidak ada error yang muncul ke user

### 3. Script SQL untuk Membuat Tabel Voucher
File `create_voucher_tables.sql` berisi script untuk membuat:
- Tabel `voucher` - menyimpan data voucher/kupon
- Tabel `voucher_user` - tracking penggunaan voucher per user
- Sample data voucher

## Cara Mengatasi Sepenuhnya

### Opsi 1: Jalankan Script SQL Manual
```bash
# Login ke MySQL dan pilih database
mysql -u root -p
use order_makanan;

# Jalankan script dari file
source create_voucher_tables.sql;
```

### Opsi 2: Copy-paste SQL ke phpMyAdmin
Buka file `create_voucher_tables.sql` dan jalankan query-nya di phpMyAdmin.

### Opsi 3: Nonaktifkan Fitur Voucher Sepenuhnya
Jika tidak memerlukan fitur voucher, hapus semua kode terkait voucher di:
- `app/Controllers/Checkout.php`
- View checkout
- Model VoucherModel dan VoucherUserModel

## Status Setelah Fix
- ✅ Error database teratasi
- ✅ Checkout process berjalan normal
- ✅ Aplikasi stabil tanpa crash
- ⚠️ Fitur voucher belum aktif (memerlukan tabel di database)

## Sample Voucher Data
Setelah tabel dibuat, akan ada 3 sample voucher:
1. WELCOME10 - Diskon 10% untuk pembelian pertama
2. HEMAT15 - Hemat 15% untuk pembelian minimal 100rb
3. GRATIS20 - Gratis ongkir untuk pembelian minimal 75rb