-- ============================================
-- UPDATE VOUCHER TABLES TO NEW STRUCTURE
-- Mengubah dari struktur lama (voucher) ke struktur baru (vouchers)
-- ============================================

-- Hapus tabel lama jika ada
DROP TABLE IF EXISTS `voucher_user`;
DROP TABLE IF EXISTS `voucher`;

-- Tabel vouchers (struktur baru)
CREATE TABLE IF NOT EXISTS `vouchers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `code` varchar(20) NOT NULL UNIQUE,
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

-- Tabel voucher_user untuk tracking penggunaan voucher per user
CREATE TABLE IF NOT EXISTS `voucher_user` (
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

-- Insert sample voucher data
INSERT INTO `vouchers` (`name`, `code`, `description`, `discount_type`, `discount_value`, `max_discount`, `min_purchase`, `start_date`, `end_date`, `status`, `usage_limit`) VALUES
('Diskon Selamat Datang', 'WELCOME10', 'Diskon 10% untuk pembelian pertama - Maksimal potongan Rp 25.000', 'percent', 10.00, 25000.00, 50000.00, '2026-02-01 00:00:00', '2026-12-31 23:59:59', 'active', 1000),
('Hemat Belanja', 'HEMAT15', 'Hemat 15% untuk pembelian minimal Rp 100.000 - Maksimal potongan Rp 50.000', 'percent', 15.00, 50000.00, 100000.00, '2026-02-01 00:00:00', '2026-06-30 23:59:59', 'active', 500),
('Gratis Ongkir', 'GRATIS20K', 'Gratis Rp 20.000 untuk pembelian minimal Rp 75.000', 'fixed', 20000.00, NULL, 75000.00, '2026-02-01 00:00:00', '2026-03-31 23:59:59', 'active', 200),
('Member Setia', 'MEMBER25', 'Diskon 25% untuk member setia - Minimal belanja Rp 150.000', 'percent', 25.00, 100000.00, 150000.00, '2026-02-01 00:00:00', '2026-12-31 23:59:59', 'active', 300),
('Potongan Besar', 'DISKON50K', 'Potongan langsung Rp 50.000 - Minimal belanja Rp 200.000', 'fixed', 50000.00, NULL, 200000.00, '2026-02-01 00:00:00', '2026-04-30 23:59:59', 'active', 100);

-- ============================================
-- SELESAI
-- ============================================
