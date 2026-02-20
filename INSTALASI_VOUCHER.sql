-- ============================================
-- PANDUAN INSTALASI FITUR VOUCHER
-- ============================================

-- LANGKAH 1: Login ke MySQL
-- Buka Command Prompt atau PowerShell, lalu jalankan:
-- mysql -u root -p
-- Masukkan password MySQL Anda (biasanya kosong untuk Laragon)

-- LANGKAH 2: Pilih database
USE order_makanan;

-- LANGKAH 3: Jalankan perintah berikut untuk membuat tabel voucher

-- Tabel voucher untuk menyimpan voucher/kupon diskon
CREATE TABLE IF NOT EXISTS `voucher` (
  `id_voucher` int NOT NULL AUTO_INCREMENT,
  `nama_voucher` varchar(100) NOT NULL,
  `deskripsi` text,
  `nilai_diskon` decimal(10,2) NOT NULL DEFAULT '0.00',
  `tipe_diskon` enum('persen','nominal') NOT NULL DEFAULT 'persen',
  `minimal_belanja` decimal(10,2) NOT NULL DEFAULT '0.00',
  `maksimal_diskon` decimal(10,2) DEFAULT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `jumlah_maksimal` int DEFAULT NULL,
  `jumlah_terpakai` int NOT NULL DEFAULT '0',
  `status` enum('aktif','nonaktif','expired') NOT NULL DEFAULT 'aktif',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_voucher`),
  KEY `idx_status` (`status`),
  KEY `idx_tanggal` (`tanggal_mulai`,`tanggal_selesai`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Tabel voucher_user untuk tracking penggunaan voucher per user
CREATE TABLE IF NOT EXISTS `voucher_user` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_voucher` int NOT NULL,
  `id_pembeli` int NOT NULL,
  `id_pesanan` int DEFAULT NULL,
  `tanggal_pakai` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `nilai_diskon_terpakai` decimal(10,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`id`),
  KEY `idx_voucher_user` (`id_voucher`,`id_pembeli`),
  KEY `idx_id_pembeli` (`id_pembeli`),
  KEY `idx_id_pesanan` (`id_pesanan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- LANGKAH 4: Insert data voucher sample
INSERT INTO `voucher` (`nama_voucher`, `deskripsi`, `nilai_diskon`, `tipe_diskon`, `minimal_belanja`, `maksimal_diskon`, `tanggal_mulai`, `tanggal_selesai`, `jumlah_maksimal`, `status`) VALUES
('WELCOME10', 'Diskon 10% untuk pembelian pertama - Maksimal potongan Rp 25.000', 10.00, 'persen', 50000.00, 25000.00, '2026-02-01', '2026-12-31', 1000, 'aktif'),
('HEMAT15', 'Hemat 15% untuk pembelian minimal Rp 100.000 - Maksimal potongan Rp 50.000', 15.00, 'persen', 100000.00, 50000.00, '2026-02-01', '2026-06-30', 500, 'aktif'),
('GRATIS20', 'Gratis Rp 20.000 untuk pembelian minimal Rp 75.000', 20000.00, 'nominal', 75000.00, NULL, '2026-02-01', '2026-03-31', 200, 'aktif'),
('MEMBER25', 'Diskon 25% untuk member setia - Minimal belanja Rp 150.000', 25.00, 'persen', 150000.00, 100000.00, '2026-02-01', '2026-12-31', 300, 'aktif'),
('DISKON50K', 'Potongan langsung Rp 50.000 - Minimal belanja Rp 200.000', 50000.00, 'nominal', 200000.00, NULL, '2026-02-01', '2026-04-30', 100, 'aktif');

-- LANGKAH 5: Verifikasi data
SELECT * FROM voucher;

-- Selesai! Fitur voucher siap digunakan.
