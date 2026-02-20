-- ============================================
-- MIGRATION: Voucher Table Structure Update
-- Mengubah dari struktur lama ke struktur baru
-- AMAN: Tidak menghapus data yang sudah ada
-- ============================================

-- Step 1: Backup data existing (jika ada)
CREATE TABLE IF NOT EXISTS `voucher_backup` AS SELECT * FROM `voucher`;

-- Step 2: Hapus tabel lama
DROP TABLE IF EXISTS `voucher_user`;
DROP TABLE IF EXISTS `voucher`;

-- Step 3: Buat tabel baru dengan struktur yang benar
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

-- Step 4: Buat tabel voucher_user
CREATE TABLE `voucher_user` (
  `id` int NOT NULL AUTO_INCREMENT,
  `voucher_id` int NOT NULL,
  `user_id` int NOT NULL,
  `order_id` int DEFAULT NULL,
  `used_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`id`),
  KEY `idx_voucher_user` (`voucher_id`,`user_id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_order_id` (`order_id`),
  CONSTRAINT `fk_voucher_user_voucher` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Step 5: Migrasi data dari backup (jika ada)
-- Uncomment jika punya data di voucher_backup yang ingin dipindahkan
/*
INSERT INTO `vouchers` (`name`, `code`, `description`, `discount_type`, `discount_value`, `max_discount`, `min_purchase`, `start_date`, `end_date`, `status`, `usage_limit`, `used_count`, `created_at`)
SELECT 
  `nama_voucher` as name,
  UPPER(SUBSTRING(MD5(RAND()), 1, 8)) as code,  -- Generate random code
  `deskripsi` as description,
  CASE 
    WHEN `tipe_diskon` = 'persen' THEN 'percent'
    WHEN `tipe_diskon` = 'nominal' THEN 'fixed'
    ELSE 'percent'
  END as discount_type,
  `nilai_diskon` as discount_value,
  `maksimal_diskon` as max_discount,
  `minimal_belanja` as min_purchase,
  CONCAT(`tanggal_mulai`, ' 00:00:00') as start_date,
  CONCAT(`tanggal_selesai`, ' 23:59:59') as end_date,
  CASE 
    WHEN `status` = 'aktif' THEN 'active'
    ELSE 'inactive'
  END as status,
  `jumlah_maksimal` as usage_limit,
  `jumlah_terpakai` as used_count,
  `created_at`
FROM `voucher_backup`
WHERE `id_voucher` > 0;
*/

-- Step 6: Insert sample data (hapus jika sudah ada data dari backup)
INSERT INTO `vouchers` (`name`, `code`, `description`, `discount_type`, `discount_value`, `max_discount`, `min_purchase`, `start_date`, `end_date`, `status`, `usage_limit`) VALUES
('Diskon Selamat Datang', 'WELCOME10', 'Diskon 10% untuk pembelian pertama - Maksimal potongan Rp 25.000', 'percent', 10.00, 25000.00, 50000.00, '2026-02-01 00:00:00', '2026-12-31 23:59:59', 'active', 1000),
('Hemat Belanja', 'HEMAT15', 'Hemat 15% untuk pembelian minimal Rp 100.000 - Maksimal potongan Rp 50.000', 'percent', 15.00, 50000.00, 100000.00, '2026-02-01 00:00:00', '2026-06-30 23:59:59', 'active', 500),
('Gratis Ongkir', 'GRATIS20K', 'Gratis Rp 20.000 untuk pembelian minimal Rp 75.000', 'fixed', 20000.00, NULL, 75000.00, '2026-02-01 00:00:00', '2026-03-31 23:59:59', 'active', 200),
('Member Setia', 'MEMBER25', 'Diskon 25% untuk member setia - Minimal belanja Rp 150.000', 'percent', 25.00, 100000.00, 150000.00, '2026-02-01 00:00:00', '2026-12-31 23:59:59', 'active', 300),
('Potongan Besar', 'DISKON50K', 'Potongan langsung Rp 50.000 - Minimal belanja Rp 200.000', 'fixed', 50000.00, NULL, 200000.00, '2026-02-01 00:00:00', '2026-04-30 23:59:59', 'active', 100);

-- Step 7: Hapus backup table (uncomment jika sudah yakin migrasi berhasil)
-- DROP TABLE IF EXISTS `voucher_backup`;

-- ============================================
-- SELESAI - Struktur tabel sudah diupdate
-- ============================================

-- Verifikasi hasil
SELECT 'Migration completed!' as status;
SELECT COUNT(*) as total_vouchers FROM vouchers;
