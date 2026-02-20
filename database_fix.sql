-- Database Fix Script untuk order_makanan
-- Tanggal: 2026-01-14
-- Deskripsi: Memperbaiki inkonsistensi dan optimasi database

-- ============================================
-- 1. STANDARDISASI STATUS PEMBAYARAN
-- ============================================
UPDATE pesanan 
SET status_pembayaran = 'menunggu' 
WHERE status_pembayaran = '' OR status_pembayaran IS NULL;

ALTER TABLE pesanan 
MODIFY status_pembayaran ENUM('menunggu','terbayar') NOT NULL DEFAULT 'menunggu';

-- ============================================
-- 2. HAPUS DUPLIKASI REVIEW
-- ============================================
-- Hapus review duplikat (review yang sama untuk pesanan yang sama)
DELETE FROM review 
WHERE id_review = 3;

-- ============================================
-- 3. CLEANUP FIELD YANG TIDAK TERPAKAI
-- ============================================
-- Hapus kolom 'jumlah' di menu_bahan (tidak terpakai, sudah ada jumlah_dibutuhkan)
ALTER TABLE menu_bahan 
DROP COLUMN jumlah;

-- ============================================
-- 4. TAMBAH INDEXES UNTUK PERFORMA
-- ============================================
-- Index untuk sorting dan filtering pesanan
ALTER TABLE pesanan 
ADD INDEX idx_tanggal_pesan (tanggal_pesan);

ALTER TABLE pesanan 
ADD INDEX idx_status_pesanan (status_pesanan);

-- Index untuk query by user
ALTER TABLE pesanan 
ADD INDEX idx_id_pembeli (id_pembeli);

ALTER TABLE pesanan 
ADD INDEX idx_id_penjual (id_penjual);

-- Index untuk notifications
ALTER TABLE notifications 
ADD INDEX idx_status (status);

ALTER TABLE notifications 
ADD INDEX idx_id_pengguna (id_pengguna);

-- Index untuk menu
ALTER TABLE menu 
ADD INDEX idx_status_tersedia (status_tersedia);

-- Index untuk keranjang
ALTER TABLE keranjang 
ADD INDEX idx_id_pembeli (id_pembeli);

-- ============================================
-- 5. TAMBAH CONSTRAINTS
-- ============================================
-- Mencegah duplikasi review untuk pesanan dan menu yang sama
ALTER TABLE review 
ADD UNIQUE KEY unique_review (id_pesanan, id_pembeli, id_menu);

-- ============================================
-- 6. DROP TABEL PEMBAYARAN (TIDAK TERPAKAI)
-- ============================================
-- OPTIONAL: Uncomment jika ingin menghapus tabel pembayaran yang tidak terpakai
-- DROP TABLE IF EXISTS pembayaran;

-- ============================================
-- 7. UPGRADE PASSWORD HASHING
-- ============================================
-- CATATAN: Password sekarang menggunakan MD5 (tidak aman)
-- Migration di atas akan mengupdate ke bcrypt
-- Setelah migration, user harus login dengan password baru:
-- admin@example.com -> admin123
-- pembeli@example.com -> 123456
-- penjual@example.com -> 123456
-- admin@fleetlogistic.com -> admin123456

-- ============================================
-- 8. TAMBAH TIMESTAMPS YANG MISSING
-- ============================================
-- Pastikan semua tabel penting punya created_at dan updated_at
ALTER TABLE kategori_menu 
ADD COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
ADD COLUMN updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP;

ALTER TABLE keranjang 
ADD COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
ADD COLUMN updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP;

-- ============================================
-- 9. OPTIMASI TABEL
-- ============================================
OPTIMIZE TABLE pengguna;
OPTIMIZE TABLE pesanan;
OPTIMIZE TABLE detail_pesanan;
OPTIMIZE TABLE menu;
OPTIMIZE TABLE bahan;
OPTIMIZE TABLE keranjang;
OPTIMIZE TABLE notifications;
OPTIMIZE TABLE review;

-- ============================================
-- VERIFIKASI
-- ============================================
-- Cek indexes yang sudah dibuat
-- SHOW INDEX FROM pesanan;
-- SHOW INDEX FROM notifications;
-- SHOW INDEX FROM menu;

-- Cek struktur tabel setelah perubahan
-- DESCRIBE pesanan;
-- DESCRIBE menu_bahan;
-- DESCRIBE review;

-- ============================================
-- SELESAI
-- ============================================
-- Backup database sebelum menjalankan script ini!
-- Jalankan migration dengan: php spark migrate
-- Atau jalankan SQL ini langsung di phpMyAdmin/MySQL client
