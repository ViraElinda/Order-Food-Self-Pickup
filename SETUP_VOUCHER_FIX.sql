-- ============================================
-- SETUP VOUCHER SYSTEM - STRUKTUR FINAL
-- Jalankan SQL ini untuk memperbaiki sistem voucher
-- ============================================

-- Hapus tabel lama jika ada konflik
DROP TABLE IF EXISTS `voucher_user`;
DROP TABLE IF EXISTS `voucher`;
DROP TABLE IF EXISTS `vouchers`;

-- ============================================
-- Tabel vouchers (struktur baru yang konsisten)
-- ============================================
CREATE TABLE `vouchers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `code` varchar(20) NOT NULL,
  `description` text,
  `discount_type` enum('percent','fixed') NOT NULL DEFAULT 'percent',
  `discount_value` decimal(10,2) NOT NULL DEFAULT '0.00',
  `max_discount` decimal(10,2) DEFAULT NULL,
  `min_purchase` decimal(10,2) NOT NULL DEFAULT '0.00',
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `usage_limit` int DEFAULT NULL,
  `used_count` int NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_code` (`code`),
  KEY `idx_status` (`status`),
  KEY `idx_dates` (`start_date`,`end_date`),
  KEY `idx_code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabel voucher_user (tracking penggunaan per user)
-- Menggunakan nama kolom id_voucher, id_pembeli, id_pesanan
-- untuk konsistensi dengan tabel lain di sistem
-- ============================================
CREATE TABLE `voucher_user` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_voucher` int NOT NULL,
  `id_pembeli` int NOT NULL,
  `id_pesanan` int DEFAULT NULL,
  `nilai_diskon_terpakai` decimal(10,2) NOT NULL DEFAULT '0.00',
  `tanggal_pakai` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_voucher_user` (`id_voucher`,`id_pembeli`),
  KEY `idx_id_pembeli` (`id_pembeli`),
  KEY `idx_id_pesanan` (`id_pesanan`),
  CONSTRAINT `fk_voucher_user_voucher` FOREIGN KEY (`id_voucher`) REFERENCES `vouchers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_voucher_user_pembeli` FOREIGN KEY (`id_pembeli`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tambah kolom di tabel pesanan untuk menyimpan info voucher
-- ============================================
ALTER TABLE `pesanan` 
ADD COLUMN IF NOT EXISTS `id_voucher` int DEFAULT NULL AFTER `total_harga`,
ADD COLUMN IF NOT EXISTS `potongan_voucher` decimal(10,2) DEFAULT 0.00 AFTER `id_voucher`,
ADD KEY `idx_id_voucher` (`id_voucher`);

-- ============================================
-- Insert sample voucher data (aktif Feb 2026)
-- ============================================
INSERT INTO `vouchers` (`name`, `code`, `description`, `discount_type`, `discount_value`, `max_discount`, `min_purchase`, `start_date`, `end_date`, `status`, `usage_limit`) VALUES
-- VOUCHER UNTUK PEMBELIAN KECIL (cocok untuk pembeli baru)
('Diskon Pemula', 'NEWBIE5', 'Diskon 5% untuk pembelian pertama - Minimal belanja Rp 10.000', 'percent', 5.00, 5000.00, 10000.00, '2026-02-01 00:00:00', '2026-12-31 23:59:59', 'active', NULL),
('Hemat 3K', 'HEMAT3K', 'Potongan Rp 3.000 untuk minimal belanja Rp 15.000', 'fixed', 3000.00, NULL, 15000.00, '2026-02-01 00:00:00', '2026-12-31 23:59:59', 'active', NULL),
('First Buy', 'FIRSTBUY', 'Diskon 8% untuk pembeli baru - Minimal Rp 20.000', 'percent', 8.00, 10000.00, 20000.00, '2026-02-01 00:00:00', '2026-12-31 23:59:59', 'active', NULL),
('Diskon 10K', 'POTONGAN10K', 'Gratis Rp 10.000 untuk belanja minimal Rp 30.000', 'fixed', 10000.00, NULL, 30000.00, '2026-02-01 00:00:00', '2026-06-30 23:59:59', 'active', NULL),

-- VOUCHER UNTUK PEMBELIAN MENENGAH
('Diskon Selamat Datang', 'WELCOME10', 'Diskon 10% untuk pembelian pertama - Maksimal potongan Rp 25.000', 'percent', 10.00, 25000.00, 50000.00, '2026-02-01 00:00:00', '2026-12-31 23:59:59', 'active', NULL),
('Potongan 20 Ribu', 'GRATIS20K', 'Gratis Rp 20.000 untuk pembelian minimal Rp 75.000', 'fixed', 20000.00, NULL, 75000.00, '2026-02-01 00:00:00', '2026-03-31 23:59:59', 'active', NULL),
('Promo Valentine', 'LOVE14', 'Diskon 14% spesial Valentine - Minimal belanja Rp 80.000', 'percent', 14.00, 30000.00, 80000.00, '2026-02-10 00:00:00', '2026-02-20 23:59:59', 'active', 100),

-- VOUCHER UNTUK PEMBELIAN BESAR
('Hemat Belanja', 'HEMAT15', 'Hemat 15% untuk pembelian minimal Rp 100.000 - Maksimal potongan Rp 50.000', 'percent', 15.00, 50000.00, 100000.00, '2026-02-01 00:00:00', '2026-06-30 23:59:59', 'active', NULL),
('Member Setia', 'MEMBER25', 'Diskon 25% untuk member setia - Minimal belanja Rp 150.000', 'percent', 25.00, 100000.00, 150000.00, '2026-02-01 00:00:00', '2026-12-31 23:59:59', 'active', NULL),
('Diskon Jumbo', 'DISKON50K', 'Potongan langsung Rp 50.000 - Minimal belanja Rp 200.000', 'fixed', 50000.00, NULL, 200000.00, '2026-02-01 00:00:00', '2026-04-30 23:59:59', 'active', NULL),
('Super Hemat', 'SUPER30', 'Diskon 30% untuk belanja di atas Rp 300.000', 'percent', 30.00, 150000.00, 300000.00, '2026-02-01 00:00:00', '2026-12-31 23:59:59', 'active', 50);

-- ============================================
-- SELESAI
-- Voucher system siap digunakan!
-- ============================================
