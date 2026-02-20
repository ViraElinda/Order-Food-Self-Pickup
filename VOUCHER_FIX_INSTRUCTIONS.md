# 🎟️ PANDUAN MEMPERBAIKI SISTEM VOUCHER

## Masalah
Voucher tidak muncul di halaman checkout pembeli karena tabel database belum dibuat atau menggunakan struktur yang salah.

## Solusi

### Langkah 1: Jalankan SQL Setup
1. Buka **phpMyAdmin** atau **MySQL client** Anda
2. Pilih database `fleet_logistic` (atau nama database Anda)
3. Buka file `SETUP_VOUCHER_FIX.sql`
4. **Copy seluruh isi file** dan jalankan di SQL query

### Langkah 2: Verifikasi Tabel
Pastikan tabel berikut sudah dibuat:
- ✅ `vouchers` (tabel utama voucher)
- ✅ `voucher_user` (tracking penggunaan voucher)
- ✅ Kolom `id_voucher` dan `potongan_voucher` di tabel `pesanan`

### Langkah 3: Cek Data Voucher
Jalankan query ini untuk memastikan voucher sudah ada:
```sql
SELECT * FROM vouchers WHERE status = 'active';
```

Seharusnya ada 7 voucher aktif yang bisa digunakan.

## Fitur Voucher yang Tersedia

### 1. **WELCOME10**
- Diskon: 10%
- Min. Belanja: Rp 50.000
- Max. Potongan: Rp 25.000
- Berlaku s/d: 31 Des 2026

### 2. **HEMAT15**
- Diskon: 15%
- Min. Belanja: Rp 100.000
- Max. Potongan: Rp 50.000
- Berlaku s/d: 30 Jun 2026

### 3. **GRATIS20K**
- Diskon: Rp 20.000 (fixed)
- Min. Belanja: Rp 75.000
- Berlaku s/d: 31 Mar 2026

### 4. **MEMBER25**
- Diskon: 25%
- Min. Belanja: Rp 150.000
- Max. Potongan: Rp 100.000
- Berlaku s/d: 31 Des 2026

### 5. **DISKON50K**
- Diskon: Rp 50.000 (fixed)
- Min. Belanja: Rp 200.000
- Berlaku s/d: 30 Apr 2026

### 6. **LOVE14**
- Diskon: 14%
- Min. Belanja: Rp 80.000
- Max. Potongan: Rp 30.000
- Berlaku s/d: 20 Feb 2026
- Kuota: 100 pengguna

### 7. **SUPER30**
- Diskon: 30%
- Min. Belanja: Rp 300.000
- Max. Potongan: Rp 150.000
- Berlaku s/d: 31 Des 2026
- Kuota: 50 pengguna

## Cara Penggunaan Voucher (Pembeli)

1. **Tambahkan item ke keranjang** dengan total minimal sesuai voucher
2. Klik **"Lanjut ke Checkout"**
3. Di halaman checkout, akan muncul **daftar voucher yang tersedia**
4. **Pilih voucher** yang ingin digunakan (hanya 1 voucher per transaksi)
5. Sistem akan **otomatis menghitung potongan**
6. Klik **"Proses Pesanan"**

## Cara Mengelola Voucher (Admin)

1. Login sebagai **Admin**
2. Klik menu **"Voucher"** di sidebar
3. Tersedia fitur:
   - ➕ **Tambah Voucher Baru**
   - ✏️ **Edit Voucher**
   - 🗑️ **Hapus Voucher**
   - 🔄 **Toggle Status** (Aktif/Nonaktif)

## Aturan Sistem Voucher

1. ✅ **Satu voucher per transaksi**
2. ✅ **Voucher hanya bisa digunakan 1x per user**
3. ✅ **Otomatis cek minimal belanja**
4. ✅ **Otomatis cek masa berlaku**
5. ✅ **Otomatis cek status aktif**
6. ✅ **Tracking penggunaan voucher**

## Troubleshooting

### Voucher tidak muncul?
1. Pastikan total belanja ≥ minimal belanja voucher
2. Cek voucher masih dalam masa berlaku
3. Cek status voucher = 'active'
4. Pastikan user belum pernah pakai voucher tersebut

### Error saat checkout?
1. Refresh halaman
2. Cek koneksi database
3. Lihat log error di `writable/logs/`

## Struktur Database

### Tabel `vouchers`
```
- id (PK)
- name (nama voucher)
- code (kode unik)
- description
- discount_type (percent/fixed)
- discount_value (nilai diskon)
- max_discount (batas maksimal potongan)
- min_purchase (minimal belanja)
- start_date & end_date
- status (active/inactive)
- usage_limit (kuota)
- used_count (jumlah terpakai)
```

### Tabel `voucher_user`
```
- id (PK)
- id_voucher (FK → vouchers.id)
- id_pembeli (FK → pengguna.id_pengguna)
- id_pesanan (FK → pesanan.id_pesanan)
- nilai_diskon_terpakai
- tanggal_pakai
```

---

✅ **Setelah menjalankan SQL setup, sistem voucher akan langsung berfungsi!**
