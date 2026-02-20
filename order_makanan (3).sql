-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 14, 2026 at 01:59 AM
-- Server version: 8.0.30
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `order_makanan`
--

-- --------------------------------------------------------

--
-- Table structure for table `bahan`
--

CREATE TABLE `bahan` (
  `id_bahan` int NOT NULL,
  `nama_bahan` varchar(100) NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `satuan` varchar(50) DEFAULT 'pcs',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bahan`
--

INSERT INTO `bahan` (`id_bahan`, `nama_bahan`, `stok`, `satuan`, `created_at`, `updated_at`) VALUES
(1, 'roti burger', 15, 'pcs', '2026-01-12 05:53:08', '2026-01-13 03:10:05'),
(3, 'tomat', 15, 'pcs', '2026-01-12 06:20:37', '2026-01-13 03:09:32'),
(4, 'beef', 0, 'pcs', '2026-01-13 02:50:10', '2026-01-13 04:03:59'),
(5, 'selada', 10, 'pcs', '2026-01-13 02:50:42', '2026-01-13 03:04:49'),
(6, 'bubuk matcha', 14, 'gram', '2026-01-13 02:51:25', '2026-01-14 01:46:53'),
(7, 'susu', 14, 'ml', '2026-01-13 02:51:55', '2026-01-14 01:46:53');

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id_detail` int NOT NULL,
  `id_pesanan` int NOT NULL,
  `id_menu` int NOT NULL,
  `jumlah` int NOT NULL,
  `harga_satuan` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`id_detail`, `id_pesanan`, `id_menu`, `jumlah`, `harga_satuan`, `subtotal`) VALUES
(1, 1, 2, 1, '15000.00', '15000.00'),
(2, 2, 2, 1, '15000.00', '15000.00'),
(3, 7, 2, 4, '15000.00', '60000.00'),
(4, 8, 2, 1, '15000.00', '15000.00'),
(5, 9, 2, 1, '15000.00', '15000.00'),
(6, 10, 2, 1, '15000.00', '15000.00'),
(7, 11, 2, 1, '15000.00', '15000.00'),
(8, 12, 2, 1, '15000.00', '15000.00'),
(9, 13, 2, 1, '15000.00', '15000.00'),
(10, 14, 2, 1, '15000.00', '15000.00'),
(11, 15, 2, 2, '15000.00', '30000.00'),
(12, 16, 2, 1, '15000.00', '15000.00'),
(13, 17, 2, 1, '15000.00', '15000.00'),
(14, 18, 2, 1, '15000.00', '15000.00'),
(15, 19, 2, 1, '15000.00', '15000.00'),
(16, 20, 2, 1, '15000.00', '15000.00'),
(17, 21, 2, 1, '15000.00', '15000.00'),
(18, 22, 2, 1, '15000.00', '15000.00'),
(19, 23, 4, 1, '18000.00', '18000.00'),
(20, 24, 4, 1, '18000.00', '18000.00'),
(21, 25, 4, 1, '18000.00', '18000.00'),
(22, 26, 4, 3, '18000.00', '54000.00'),
(23, 27, 2, 1, '15000.00', '15000.00'),
(24, 28, 3, 1, '25000.00', '25000.00'),
(25, 29, 2, 1, '15000.00', '15000.00'),
(26, 30, 2, 1, '15000.00', '15000.00'),
(27, 31, 2, 5, '15000.00', '75000.00'),
(28, 32, 2, 1, '15000.00', '15000.00'),
(29, 33, 2, 1, '15000.00', '15000.00'),
(30, 34, 2, 5, '15000.00', '75000.00'),
(31, 35, 2, 1, '15000.00', '15000.00'),
(32, 36, 2, 1, '15000.00', '15000.00'),
(33, 37, 3, 2, '25000.00', '50000.00'),
(34, 37, 4, 1, '18000.00', '18000.00'),
(35, 38, 4, 1, '18000.00', '18000.00'),
(36, 39, 4, 1, '18000.00', '18000.00'),
(37, 40, 4, 1, '18000.00', '18000.00'),
(38, 41, 4, 1, '18000.00', '18000.00'),
(39, 42, 4, 1, '18000.00', '18000.00');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_menu`
--

CREATE TABLE `kategori_menu` (
  `id_kategori` int NOT NULL,
  `nama_kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kategori_menu`
--

INSERT INTO `kategori_menu` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Makanan'),
(2, 'Minuman'),
(3, 'Snack');

-- --------------------------------------------------------

--
-- Table structure for table `keranjang`
--

CREATE TABLE `keranjang` (
  `id_keranjang` int NOT NULL,
  `id_pembeli` int NOT NULL,
  `id_menu` int NOT NULL,
  `jumlah` int NOT NULL,
  `catatan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id_menu` int NOT NULL,
  `id_penjual` int NOT NULL,
  `id_kategori` int NOT NULL,
  `nama_menu` varchar(100) NOT NULL,
  `deskripsi` text,
  `harga` decimal(10,2) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status_tersedia` enum('tersedia','habis') DEFAULT 'tersedia',
  `stok_hari_ini` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id_menu`, `id_penjual`, `id_kategori`, `nama_menu`, `deskripsi`, `harga`, `foto`, `status_tersedia`, `stok_hari_ini`) VALUES
(2, 2, 3, 'Burger Original', 'burger enak', '15000.00', '1767757965_3c7bd1eb4e48a2d236ff.jpg', 'habis', 0),
(3, 2, 1, 'Ramen', 'enak', '25000.00', '1767932656_1122c5dfac21e3786387.jpg', 'tersedia', 0),
(4, 2, 2, 'Matcha', 'seger', '18000.00', '1767933000_9d51cfaf467f07ee55b3.jpg', 'tersedia', 0),
(5, 2, 3, 'French Fries', 'gurih', '15000.00', '1767934315_8f06a2b3273398425cb2.jpg', 'tersedia', 0);

-- --------------------------------------------------------

--
-- Table structure for table `menu_bahan`
--

CREATE TABLE `menu_bahan` (
  `id_menu` int NOT NULL,
  `id_bahan` int NOT NULL,
  `jumlah_dibutuhkan` int NOT NULL DEFAULT '1',
  `jumlah` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `menu_bahan`
--

INSERT INTO `menu_bahan` (`id_menu`, `id_bahan`, `jumlah_dibutuhkan`, `jumlah`) VALUES
(2, 1, 2, 0),
(2, 3, 1, 0),
(2, 4, 1, 0),
(2, 5, 1, 0),
(4, 6, 1, 0),
(4, 7, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint UNSIGNED NOT NULL,
  `version` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `namespace` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-01-12-000000', 'App\\Database\\Migrations\\AddStokHariIniToMenu', 'default', 'App', 1768153193, 1),
(2, '2026-01-12-073700', 'App\\Database\\Migrations\\AddJumlahDibutuhkanToMenuBahan', 'default', 'App', 1768203943, 2);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int NOT NULL,
  `id_pengguna` int NOT NULL,
  `pesan` text NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `status` enum('unread','read') DEFAULT 'unread',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `id_pengguna`, `pesan`, `link`, `status`, `created_at`, `updated_at`) VALUES
(1, 6, 'Status pesanan #22 berubah menjadi siap diambil', '/pembeli/pesanan/detail/22', 'read', '2026-01-09 02:52:09', '2026-01-14 01:47:11'),
(2, 6, 'Status pesanan #21 berubah menjadi selesai', '/pembeli/pesanan/detail/21', 'read', '2026-01-09 03:15:11', '2026-01-14 01:47:11'),
(3, 6, 'Status pesanan #21 berubah menjadi selesai', '/pembeli/pesanan/detail/21', 'read', '2026-01-09 03:15:13', '2026-01-14 01:47:11'),
(4, 6, 'Status pesanan #22 berubah menjadi selesai', '/pembeli/pesanan/detail/22', 'read', '2026-01-09 03:26:32', '2026-01-14 01:47:11'),
(5, 6, 'Status pesanan #20 berubah menjadi selesai', '/pembeli/pesanan/detail/20', 'read', '2026-01-09 04:35:57', '2026-01-14 01:47:11'),
(6, 6, 'Status pesanan #26 berubah menjadi siap diambil', '/pembeli/pesanan/detail/26', 'read', '2026-01-09 06:23:11', '2026-01-14 01:47:11'),
(7, 6, 'Status pesanan #36 berubah menjadi siap diambil', '/pembeli/pesanan/detail/36', 'read', '2026-01-12 08:04:46', '2026-01-14 01:47:11'),
(8, 6, 'Status pesanan #35 berubah menjadi siap diambil', '/pembeli/pesanan/detail/35', 'read', '2026-01-12 08:25:25', '2026-01-14 01:47:11'),
(9, 6, 'Status pesanan #34 berubah menjadi siap diambil', '/pembeli/pesanan/detail/34', 'read', '2026-01-12 08:25:54', '2026-01-14 01:47:11'),
(10, 6, 'Status pesanan #34 berubah menjadi siap diambil', '/pembeli/pesanan/detail/34', 'read', '2026-01-14 01:41:37', '2026-01-14 01:47:11'),
(11, 6, 'Status pesanan #41 berubah menjadi diproses', '/pembeli/pesanan/detail/41', 'read', '2026-01-14 01:44:15', '2026-01-14 01:47:11'),
(12, 6, 'Status pesanan #42 berubah menjadi diproses', '/pembeli/pesanan/detail/42', 'unread', '2026-01-14 01:47:42', '2026-01-14 01:47:42');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int NOT NULL,
  `id_pesanan` int NOT NULL,
  `metode_pembayaran` enum('tunai','transfer','dummy') NOT NULL,
  `status_pembayaran` enum('belum_bayar','lunas') DEFAULT 'belum_bayar',
  `tanggal_bayar` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','penjual','pembeli') NOT NULL,
  `status_aktif` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `nama`, `email`, `password`, `role`, `status_aktif`, `created_at`) VALUES
(3, 'Admin', 'admin@example.com', 'e10adc3949ba59abbe56e057f20f883e', 'admin', 1, '2026-01-07 03:10:52'),
(6, 'Pembeli Satu', 'pembeli@example.com', 'e10adc3949ba59abbe56e057f20f883e', 'pembeli', 1, '2026-01-07 03:17:59'),
(7, 'Penjual', 'penjual@example.com', 'e10adc3949ba59abbe56e057f20f883e', 'penjual', 1, '2026-01-07 03:31:18'),
(8, 'Administrator', 'admin@fleetlogistic.com', '0192023a7bbd73250516f069df18b500', 'admin', 1, '2026-01-12 04:20:34');

-- --------------------------------------------------------

--
-- Table structure for table `penjual`
--

CREATE TABLE `penjual` (
  `id_penjual` int NOT NULL,
  `id_pengguna` int NOT NULL,
  `nama_toko` varchar(100) NOT NULL,
  `alamat` text,
  `no_telepon` varchar(20) DEFAULT NULL,
  `status_buka` enum('buka','tutup') DEFAULT 'buka'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `penjual`
--

INSERT INTO `penjual` (`id_penjual`, `id_pengguna`, `nama_toko`, `alamat`, `no_telepon`, `status_buka`) VALUES
(2, 7, 'Toko Saya', NULL, NULL, 'buka');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` int NOT NULL,
  `id_pembeli` int NOT NULL,
  `id_penjual` int NOT NULL,
  `tanggal_pesan` datetime DEFAULT CURRENT_TIMESTAMP,
  `total_harga` decimal(10,2) NOT NULL,
  `status_pesanan` enum('menunggu_pembayaran','diproses','siap_diambil','selesai','dibatalkan') DEFAULT 'menunggu_pembayaran',
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `kode_qr` varchar(100) DEFAULT NULL,
  `status_pembayaran` enum('menunggu','terbayar') DEFAULT 'menunggu',
  `qr_terverifikasi` tinyint(1) DEFAULT '0',
  `metode_pembayaran` varchar(100) DEFAULT NULL,
  `waktu_pembayaran` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `id_pembeli`, `id_penjual`, `tanggal_pesan`, `total_harga`, `status_pesanan`, `bukti_pembayaran`, `kode_qr`, `status_pembayaran`, `qr_terverifikasi`, `metode_pembayaran`, `waktu_pembayaran`) VALUES
(1, 6, 2, '2026-01-07 11:00:44', '15000.00', 'menunggu_pembayaran', NULL, NULL, 'menunggu', 0, NULL, NULL),
(2, 6, 2, '2026-01-07 11:33:28', '15000.00', 'diproses', NULL, NULL, 'menunggu', 0, NULL, NULL),
(3, 6, 2, '2026-01-07 12:04:51', '15000.00', 'menunggu_pembayaran', NULL, NULL, 'menunggu', 0, NULL, NULL),
(4, 6, 2, '2026-01-07 12:04:51', '15000.00', 'siap_diambil', NULL, NULL, 'menunggu', 0, NULL, NULL),
(5, 6, 2, '2026-01-07 12:07:04', '15000.00', 'siap_diambil', NULL, NULL, 'menunggu', 0, NULL, NULL),
(6, 6, 2, '2026-01-07 05:07:04', '15000.00', 'menunggu_pembayaran', NULL, NULL, 'menunggu', 0, NULL, NULL),
(7, 6, 2, '2026-01-08 03:00:59', '60000.00', 'menunggu_pembayaran', NULL, NULL, 'menunggu', 0, NULL, NULL),
(8, 6, 2, '2026-01-08 03:11:03', '15000.00', 'menunggu_pembayaran', NULL, NULL, 'menunggu', 0, NULL, NULL),
(9, 6, 2, '2026-01-08 03:11:44', '15000.00', 'menunggu_pembayaran', NULL, NULL, 'menunggu', 0, NULL, NULL),
(10, 6, 2, '2026-01-08 03:44:45', '15000.00', 'menunggu_pembayaran', NULL, NULL, 'menunggu', 0, NULL, NULL),
(11, 6, 2, '2026-01-08 03:45:53', '15000.00', 'menunggu_pembayaran', NULL, NULL, 'menunggu', 0, NULL, NULL),
(12, 6, 2, '2026-01-08 03:49:37', '15000.00', 'diproses', NULL, NULL, 'menunggu', 1, 'shopeepay', '2026-01-08 04:12:21'),
(13, 6, 2, '2026-01-08 04:13:42', '15000.00', 'menunggu_pembayaran', NULL, NULL, 'menunggu', 0, NULL, NULL),
(14, 6, 2, '2026-01-08 04:17:06', '15000.00', 'diproses', '1767845853_969297678cbd91e5a64b.jpeg', NULL, 'menunggu', 1, 'shopeepay', '2026-01-08 04:17:33'),
(15, 6, 2, '2026-01-08 04:25:00', '30000.00', 'menunggu_pembayaran', NULL, NULL, 'menunggu', 0, NULL, NULL),
(16, 6, 2, '2026-01-08 04:28:48', '15000.00', 'menunggu_pembayaran', NULL, NULL, 'menunggu', 0, NULL, NULL),
(17, 6, 2, '2026-01-08 04:29:56', '15000.00', 'menunggu_pembayaran', NULL, NULL, 'menunggu', 0, NULL, NULL),
(18, 6, 2, '2026-01-08 04:30:16', '15000.00', 'siap_diambil', '1767846626_acbb43b2b5fbc4bcd17c.jpeg', NULL, 'menunggu', 0, 'shopeepay', '2026-01-08 04:30:26'),
(19, 6, 2, '2026-01-09 01:51:06', '15000.00', 'diproses', '1767923475_27281311bb56dd1939b0.jpeg', NULL, 'menunggu', 0, 'shopeepay', '2026-01-09 01:51:15'),
(20, 6, 2, '2026-01-09 01:54:15', '15000.00', 'selesai', '1767923927_a68fffdf4ad8843c08f5.jpeg', NULL, 'menunggu', 0, 'shopeepay', '2026-01-09 01:58:47'),
(21, 6, 2, '2026-01-09 02:44:21', '15000.00', 'selesai', '1767926671_f1fe05cd123d14d4a3c4.jpeg', NULL, 'menunggu', 0, 'shopeepay', '2026-01-09 02:44:31'),
(22, 6, 2, '2026-01-09 02:50:10', '15000.00', 'selesai', '1767927024_d7791e07fd94e6d41802.jpg', NULL, 'menunggu', 0, 'shopeepay', '2026-01-09 02:50:24'),
(23, 6, 2, '2026-01-09 05:45:52', '18000.00', 'menunggu_pembayaran', NULL, NULL, 'menunggu', 0, NULL, NULL),
(24, 6, 2, '2026-01-09 05:58:16', '18000.00', 'diproses', '1767938351_4550a1145edb5310b5c0.jpg', NULL, 'menunggu', 0, 'shopeepay', '2026-01-09 05:59:11'),
(25, 6, 2, '2026-01-09 06:03:07', '18000.00', 'diproses', '1767938598_880c7c42a35b03c622da.jpeg', NULL, 'menunggu', 0, 'shopeepay', '2026-01-09 06:03:18'),
(26, 6, 2, '2026-01-09 06:15:02', '54000.00', 'siap_diambil', '1767939312_a588fc8c5ffcf68a48ad.jpg', NULL, 'menunggu', 0, 'shopeepay', '2026-01-09 06:15:12'),
(27, 6, 2, '2026-01-11 17:50:13', '15000.00', 'diproses', '1768153821_2add25559462bf61f388.jpg', NULL, 'menunggu', 0, 'shopeepay', '2026-01-11 17:50:21'),
(28, 6, 2, '2026-01-12 02:14:59', '25000.00', 'menunggu_pembayaran', NULL, NULL, 'menunggu', 0, NULL, NULL),
(29, 6, 2, '2026-01-12 03:30:06', '15000.00', 'diproses', NULL, NULL, 'menunggu', 1, 'shopeepay', '2026-01-12 03:30:22'),
(30, 6, 2, '2026-01-12 03:31:18', '15000.00', 'diproses', '1768188689_325cdb86fdf9343d438c.png', NULL, 'menunggu', 0, 'shopeepay', '2026-01-12 03:31:29'),
(31, 6, 2, '2026-01-12 03:57:30', '75000.00', 'diproses', '1768190260_36364cca5b83a5925cb1.png', NULL, 'menunggu', 0, 'shopeepay', '2026-01-12 03:57:40'),
(32, 6, 2, '2026-01-12 07:11:53', '15000.00', 'diproses', '1768201926_00332b00211fc91a58e1.png', NULL, 'menunggu', 0, 'shopeepay', '2026-01-12 07:12:06'),
(33, 6, 2, '2026-01-12 07:23:02', '15000.00', 'diproses', '1768202601_6233d6d45592a57f1947.jpg', NULL, 'menunggu', 0, 'shopeepay', '2026-01-12 07:23:21'),
(34, 6, 2, '2026-01-12 07:48:21', '75000.00', 'siap_diambil', NULL, NULL, 'menunggu', 0, 'cod', '2026-01-12 07:48:24'),
(35, 6, 2, '2026-01-12 07:53:42', '15000.00', 'siap_diambil', NULL, NULL, 'menunggu', 0, NULL, NULL),
(36, 6, 2, '2026-01-12 07:55:19', '15000.00', 'siap_diambil', NULL, NULL, 'menunggu', 0, 'cod', '2026-01-12 07:55:24'),
(37, 6, 2, '2026-01-13 07:31:12', '68000.00', 'menunggu_pembayaran', NULL, NULL, 'menunggu', 0, NULL, NULL),
(38, 6, 2, '2026-01-13 07:31:24', '18000.00', 'menunggu_pembayaran', '1768289595_b8272fddf32dfba4b4ad.png', NULL, '', 0, 'shopeepay', '2026-01-13 07:33:15'),
(39, 6, 2, '2026-01-13 07:40:15', '18000.00', 'menunggu_pembayaran', '1768291021_4d4cae6abdaaabd93129.png', NULL, '', 0, 'shopeepay', '2026-01-13 07:57:01'),
(40, 6, 2, '2026-01-13 08:09:31', '18000.00', 'menunggu_pembayaran', '1768291784_05a61610898ee0e42dbc.png', NULL, '', 0, 'shopeepay', '2026-01-13 08:09:44'),
(41, 6, 2, '2026-01-13 08:12:15', '18000.00', 'diproses', '1768291943_cd864b6e0d35c41e65bc.png', NULL, '', 0, 'shopeepay', '2026-01-13 08:12:23'),
(42, 6, 2, '2026-01-14 01:46:53', '18000.00', 'diproses', '1768355227_992b7a58b5e3856d3d76.png', NULL, '', 0, 'shopeepay', '2026-01-14 01:47:07');

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `id_review` int NOT NULL,
  `id_pesanan` int NOT NULL,
  `id_pembeli` int NOT NULL,
  `id_menu` int NOT NULL,
  `rating` tinyint(1) NOT NULL,
  `review` text,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `review`
--

INSERT INTO `review` (`id_review`, `id_pesanan`, `id_pembeli`, `id_menu`, `rating`, `review`, `created_at`, `updated_at`) VALUES
(2, 22, 6, 2, 5, 'enak', '2026-01-09 03:47:17', '2026-01-09 03:47:17'),
(3, 22, 6, 2, 5, 'enak', '2026-01-09 03:47:23', '2026-01-09 03:47:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bahan`
--
ALTER TABLE `bahan`
  ADD PRIMARY KEY (`id_bahan`);

--
-- Indexes for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_pesanan` (`id_pesanan`),
  ADD KEY `id_menu` (`id_menu`);

--
-- Indexes for table `kategori_menu`
--
ALTER TABLE `kategori_menu`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id_keranjang`),
  ADD KEY `id_pembeli` (`id_pembeli`),
  ADD KEY `id_menu` (`id_menu`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id_menu`),
  ADD KEY `id_penjual` (`id_penjual`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `menu_bahan`
--
ALTER TABLE `menu_bahan`
  ADD PRIMARY KEY (`id_menu`,`id_bahan`),
  ADD KEY `id_bahan` (`id_bahan`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_pesanan` (`id_pesanan`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `penjual`
--
ALTER TABLE `penjual`
  ADD PRIMARY KEY (`id_penjual`),
  ADD KEY `id_pengguna` (`id_pengguna`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD KEY `id_pembeli` (`id_pembeli`),
  ADD KEY `id_penjual` (`id_penjual`);

--
-- Indexes for table `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`id_review`),
  ADD KEY `id_menu` (`id_menu`),
  ADD KEY `id_pesanan` (`id_pesanan`),
  ADD KEY `id_pembeli` (`id_pembeli`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bahan`
--
ALTER TABLE `bahan`
  MODIFY `id_bahan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id_detail` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `kategori_menu`
--
ALTER TABLE `kategori_menu`
  MODIFY `id_kategori` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id_keranjang` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id_menu` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `penjual`
--
ALTER TABLE `penjual`
  MODIFY `id_penjual` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `id_review` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `detail_pesanan_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_pesanan_ibfk_2` FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id_menu`) ON DELETE CASCADE;

--
-- Constraints for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `keranjang_ibfk_1` FOREIGN KEY (`id_pembeli`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE,
  ADD CONSTRAINT `keranjang_ibfk_2` FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id_menu`) ON DELETE CASCADE;

--
-- Constraints for table `menu`
--
ALTER TABLE `menu`
  ADD CONSTRAINT `menu_ibfk_1` FOREIGN KEY (`id_penjual`) REFERENCES `penjual` (`id_penjual`) ON DELETE CASCADE,
  ADD CONSTRAINT `menu_ibfk_2` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_menu` (`id_kategori`) ON DELETE RESTRICT;

--
-- Constraints for table `menu_bahan`
--
ALTER TABLE `menu_bahan`
  ADD CONSTRAINT `menu_bahan_ibfk_1` FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id_menu`) ON DELETE CASCADE,
  ADD CONSTRAINT `menu_bahan_ibfk_2` FOREIGN KEY (`id_bahan`) REFERENCES `bahan` (`id_bahan`) ON DELETE CASCADE;

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE;

--
-- Constraints for table `penjual`
--
ALTER TABLE `penjual`
  ADD CONSTRAINT `penjual_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE;

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`id_pembeli`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE,
  ADD CONSTRAINT `pesanan_ibfk_2` FOREIGN KEY (`id_penjual`) REFERENCES `penjual` (`id_penjual`) ON DELETE CASCADE;

--
-- Constraints for table `review`
--
ALTER TABLE `review`
  ADD CONSTRAINT `review_ibfk_1` FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id_menu`),
  ADD CONSTRAINT `review_ibfk_2` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`),
  ADD CONSTRAINT `review_ibfk_3` FOREIGN KEY (`id_pembeli`) REFERENCES `pengguna` (`id_pengguna`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
