-- Tambah kolom telepon dan alamat ke tabel pengguna
-- Jalankan script ini dengan: mysql -u root order_makanan < add_telepon_alamat.sql

ALTER TABLE pengguna 
ADD COLUMN IF NOT EXISTS telepon VARCHAR(20) NULL AFTER email,
ADD COLUMN IF NOT EXISTS alamat TEXT NULL AFTER telepon;

-- Verifikasi struktur tabel
DESCRIBE pengguna;
