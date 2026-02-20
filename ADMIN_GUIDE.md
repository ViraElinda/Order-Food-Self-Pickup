# Panduan Admin - Fleet Logistic

## Akun Admin Default

**Email:** admin@fleetlogistic.com  
**Password:** admin123

## Fitur Admin

### 1. Dashboard Admin
- Melihat statistik keseluruhan sistem
- Total pengguna, penjual, pesanan, dan pendapatan
- Akses cepat ke menu kelola pengguna, pesanan, dan laporan

### 2. Kelola Pengguna
- Melihat daftar semua pengguna (admin, penjual, pembeli)
- Menambah pengguna baru
- Mengedit data pengguna
- Menghapus pengguna
- Mengubah status aktif/nonaktif pengguna
- Mengubah role pengguna

### 3. Kelola Pesanan
- Melihat semua pesanan di sistem
- Melihat detail pesanan
- Melihat status pesanan (pending, diproses, dikirim, selesai)
- Melihat informasi pembeli dan item pesanan

### 4. Laporan
- Statistik lengkap sistem
- Total pesanan, pendapatan, pengguna, dan penjual
- Breakdown status pesanan
- Ringkasan keuangan dan pengguna
- Rata-rata pendapatan per pesanan

## Cara Menggunakan

### Login sebagai Admin
1. Akses halaman login: http://localhost:8080/login
2. Masukkan email: admin@fleetlogistic.com
3. Masukkan password: admin123
4. Klik Login
5. Anda akan diarahkan ke Dashboard Admin

### Mengelola Pengguna
1. Dari dashboard, klik "Kelola Pengguna" atau akses /admin/pengguna
2. Untuk menambah pengguna baru:
   - Klik tombol "Tambah Pengguna"
   - Isi form (nama, email, password, role)
   - Klik "Simpan"
3. Untuk mengedit pengguna:
   - Klik "Edit" pada baris pengguna yang ingin diedit
   - Ubah data yang diperlukan
   - Klik "Update"
4. Untuk menghapus pengguna:
   - Klik "Hapus" pada baris pengguna
   - Konfirmasi penghapusan

### Mengelola Pesanan
1. Dari dashboard, klik "Kelola Pesanan" atau akses /admin/pesanan
2. Lihat daftar semua pesanan dengan status dan total harga
3. Klik "Detail" untuk melihat informasi lengkap pesanan

### Melihat Laporan
1. Dari dashboard, klik "Laporan" atau akses /admin/laporan
2. Lihat statistik lengkap sistem
3. Analisis data pesanan dan pendapatan

## Routes Admin

- `/admin` - Dashboard Admin
- `/admin/pengguna` - Daftar Pengguna
- `/admin/pengguna/tambah` - Tambah Pengguna
- `/admin/pengguna/edit/{id}` - Edit Pengguna
- `/admin/pengguna/hapus/{id}` - Hapus Pengguna
- `/admin/pesanan` - Daftar Pesanan
- `/admin/pesanan/detail/{id}` - Detail Pesanan
- `/admin/laporan` - Laporan Sistem

## Keamanan

- Semua routes admin dilindungi dengan RoleFilter
- Hanya pengguna dengan role "admin" yang dapat mengakses
- Password disimpan dengan enkripsi MD5
- Session divalidasi untuk setiap request

## Tips

1. **Membuat Admin Baru:**
   - Gunakan fitur "Kelola Pengguna" untuk membuat admin tambahan
   - Set role menjadi "admin"

2. **Monitoring Sistem:**
   - Periksa dashboard secara berkala untuk melihat aktivitas sistem
   - Gunakan laporan untuk analisis bisnis

3. **Manajemen Pengguna:**
   - Nonaktifkan pengguna bermasalah dengan mengubah status menjadi "Nonaktif"
   - Jangan hapus admin terakhir untuk menghindari kehilangan akses

## Troubleshooting

### Tidak bisa login sebagai admin
- Pastikan akun admin sudah dibuat dengan menjalankan: `php spark db:seed AdminSeeder`
- Periksa email dan password yang digunakan
- Pastikan status_aktif = 1 di database

### Error 403 atau redirect ke login
- Pastikan role di session adalah "admin"
- Periksa RoleFilter di app/Filters/RoleFilter.php
- Pastikan routes admin sudah dikonfigurasi dengan benar

### Data tidak muncul di dashboard
- Pastikan ada data di tabel pesanan dan pengguna
- Periksa koneksi database
- Cek error log di writable/logs/
