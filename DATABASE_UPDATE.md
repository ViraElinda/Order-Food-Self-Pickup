# Update Database - Payment Confirmation Feature

## Perubahan Database yang Diperlukan

Untuk mengaktifkan fitur konfirmasi pembayaran oleh penjual, Anda perlu menambahkan kolom baru pada tabel `pesanan`.

### SQL Query

Jalankan query SQL berikut pada database Anda:

```sql
-- Tambah kolom status_pembayaran
ALTER TABLE pesanan 
ADD COLUMN status_pembayaran VARCHAR(50) DEFAULT 'menunggu' AFTER status_pesanan;

-- Tambah kolom bukti_pembayaran jika belum ada
ALTER TABLE pesanan 
ADD COLUMN bukti_pembayaran VARCHAR(255) NULL AFTER status_pembayaran;
```

### Penjelasan Kolom

1. **status_pembayaran**
   - Type: `VARCHAR(50)`
   - Default: `'menunggu'`
   - Nilai yang mungkin:
     - `menunggu`: Belum ada konfirmasi
     - `menunggu_konfirmasi`: Bukti pembayaran sudah diupload, menunggu approval penjual
     - `lunas`: Pembayaran sudah dikonfirmasi oleh penjual
     - `ditolak`: Pembayaran ditolak oleh penjual

2. **bukti_pembayaran**
   - Type: `VARCHAR(255)`
   - Nullable: `YES`
   - Berisi: Nama file bukti pembayaran yang diupload pembeli

### Cara Menjalankan

#### Menggunakan phpMyAdmin:
1. Buka phpMyAdmin
2. Pilih database fleet-logistic
3. Klik tab "SQL"
4. Copy-paste query di atas
5. Klik "Go" atau "Kirim"

#### Menggunakan Command Line:
```bash
# Login ke MySQL
mysql -u root -p

# Pilih database
USE fleet_logistic;

# Jalankan query
ALTER TABLE pesanan ADD COLUMN status_pembayaran VARCHAR(50) DEFAULT 'menunggu' AFTER status_pesanan;
ALTER TABLE pesanan ADD COLUMN bukti_pembayaran VARCHAR(255) NULL AFTER status_pembayaran;

# Exit
exit;
```

## Fitur yang Telah Diimplementasikan

### 1. Upload Bukti Pembayaran (Pembeli)
- Pembeli dapat mengupload bukti pembayaran untuk semua metode pembayaran non-COD
- File bukti pembayaran disimpan di `public/uploads/bukti/`
- Status pembayaran otomatis berubah menjadi `menunggu_konfirmasi`

### 2. Konfirmasi Pembayaran (Penjual)
- Penjual dapat melihat bukti pembayaran yang diupload
- Penjual dapat menyetujui atau menolak pembayaran
- **Approve**: Status pembayaran → `lunas`, Status pesanan → `diproses`
- **Reject**: Status pembayaran → `ditolak`, Status pesanan → `dibatalkan`

### 3. Notifikasi
- Pembeli mendapat notifikasi saat pembayaran disetujui/ditolak
- Alert ditampilkan di halaman pesanan pembeli

### 4. UI Improvements
- Badge status pembayaran di halaman pesanan pembeli
- Alert box menunggu konfirmasi di halaman success pembayaran
- Tampilan bukti pembayaran di halaman pesanan penjual dengan tombol Approve/Reject

## Testing

Setelah menjalankan query di atas, test dengan cara:

1. Login sebagai pembeli
2. Pesan menu dengan metode pembayaran Transfer/E-Wallet/QRIS
3. Upload bukti pembayaran
4. Lihat status "Menunggu Konfirmasi" di halaman pesanan
5. Login sebagai penjual
6. Buka halaman "Pesanan Masuk"
7. Lihat bukti pembayaran dan approve/reject pesanan
8. Cek notifikasi pembeli

## Catatan Penting

⚠️ **BACKUP DATABASE** sebelum menjalankan query alterasi tabel!

⚠️ Pastikan folder `public/uploads/bukti/` sudah ada dan memiliki permission write (chmod 755 atau 777)

⚠️ Untuk pesanan lama (sebelum update), kolom `status_pembayaran` akan otomatis bernilai `'menunggu'`
