-- ============================================
-- TAMBAH VOUCHER UNTUK PEMBELIAN KECIL
-- Jalankan SQL ini untuk menambah voucher yang bisa digunakan
-- untuk total belanja rendah (cocok untuk pembeli baru)
-- ============================================

-- Tambahkan voucher untuk pembelian kecil
INSERT INTO `vouchers` (`name`, `code`, `description`, `discount_type`, `discount_value`, `max_discount`, `min_purchase`, `start_date`, `end_date`, `status`, `usage_limit`) VALUES
('Diskon Pemula', 'NEWBIE5', 'Diskon 5% untuk pembelian pertama - Minimal belanja Rp 10.000', 'percent', 5.00, 5000.00, 10000.00, '2026-02-01 00:00:00', '2026-12-31 23:59:59', 'active', NULL),
('Hemat 3K', 'HEMAT3K', 'Potongan Rp 3.000 untuk minimal belanja Rp 15.000', 'fixed', 3000.00, NULL, 15000.00, '2026-02-01 00:00:00', '2026-12-31 23:59:59', 'active', NULL),
('Diskon 10K', 'POTONGAN10K', 'Gratis Rp 10.000 untuk belanja minimal Rp 30.000', 'fixed', 10000.00, NULL, 30000.00, '2026-02-01 00:00:00', '2026-06-30 23:59:59', 'active', NULL),
('First Buy', 'FIRSTBUY', 'Diskon 8% untuk pembeli baru - Minimal Rp 20.000', 'percent', 8.00, 10000.00, 20000.00, '2026-02-01 00:00:00', '2026-12-31 23:59:59', 'active', NULL);

-- Lihat hasil
SELECT id, name, code, discount_type, discount_value, min_purchase, status 
FROM vouchers 
WHERE status = 'active'
ORDER BY min_purchase ASC;
