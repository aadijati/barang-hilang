-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 05, 2026 at 06:25 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_barang_hilang_kampus`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int NOT NULL,
  `id_admin` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_lengkap` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `id_admin`, `password_hash`, `nama_lengkap`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', '2026-05-02 21:07:07'),
(3, 'admin1', '$2y$12$tN/TOicmy1AKf4ZVq226Z.4YkLqzWugwx3nlfWJKPAyGHEW3oaxEW', 'Administrator', '2026-05-03 05:42:14');

-- --------------------------------------------------------

--
-- Table structure for table `barang_selesai`
--

CREATE TABLE `barang_selesai` (
  `id` int NOT NULL,
  `laporan_id` int NOT NULL,
  `admin_id` int DEFAULT NULL,
  `nama_pengambil` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nim_pengambil` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_pengambilan` date NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang_selesai`
--

INSERT INTO `barang_selesai` (`id`, `laporan_id`, `admin_id`, `nama_pengambil`, `nim_pengambil`, `tanggal_pengambilan`, `keterangan`, `created_at`) VALUES
(3, 3, 3, 'agil', '123456', '2026-05-04', NULL, '2026-05-04 09:40:24');

-- --------------------------------------------------------

--
-- Table structure for table `laporan`
--

CREATE TABLE `laporan` (
  `id` int NOT NULL,
  `mahasiswa_id` int NOT NULL,
  `admin_id` int DEFAULT NULL,
  `kode_barang` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_laporan` enum('Hilang','Ditemukan') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_barang` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_ditemukan` date NOT NULL,
  `lokasi_ditemukan` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `status` enum('Hilang','Ditemukan','Matched','Selesai') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `laporan`
--

INSERT INTO `laporan` (`id`, `mahasiswa_id`, `admin_id`, `kode_barang`, `jenis_laporan`, `nama_barang`, `tanggal_ditemukan`, `lokasi_ditemukan`, `deskripsi`, `status`, `created_at`, `updated_at`) VALUES
(3, 1, 3, 'TMU-2026-001', 'Ditemukan', 'dompet', '2026-05-04', 'ruangan 507', 'warna hijau', 'Selesai', '2026-05-04 04:34:48', '2026-05-04 19:15:04');

--
-- Triggers `laporan`
--
DELIMITER $$
CREATE TRIGGER `trg_kode_barang` BEFORE INSERT ON `laporan` FOR EACH ROW BEGIN
  DECLARE prefix    VARCHAR(3);
  DECLARE tahun     CHAR(4);
  DECLARE urut      INT;

  SET prefix = IF(NEW.jenis_laporan = 'menemukan_barang', 'TMU', 'AMB');
  SET tahun  = YEAR(CURDATE());

  SELECT COUNT(*) + 1 INTO urut
  FROM laporan
  WHERE jenis_laporan = NEW.jenis_laporan
    AND YEAR(created_at) = tahun;

  SET NEW.kode_barang = CONCAT(prefix, '-', tahun, '-', LPAD(urut, 3, '0'));
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id` int NOT NULL,
  `nim` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`id`, `nim`, `nama`, `created_at`) VALUES
(1, '123456', 'agil', '2026-05-03 10:24:48');

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_status`
--

CREATE TABLE `riwayat_status` (
  `id` int NOT NULL,
  `laporan_id` int NOT NULL,
  `admin_id` int DEFAULT NULL,
  `status_lama` enum('pending','diverifikasi','diklaim') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_baru` enum('pending','diverifikasi','diklaim') COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `changed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `riwayat_status`
--

INSERT INTO `riwayat_status` (`id`, `laporan_id`, `admin_id`, `status_lama`, `status_baru`, `catatan`, `changed_at`) VALUES
(7, 3, 3, 'pending', 'diverifikasi', NULL, '2026-05-04 11:35:46'),
(8, 3, 3, 'diverifikasi', 'diklaim', NULL, '2026-05-04 11:36:02'),
(9, 3, 3, 'diverifikasi', 'diklaim', NULL, '2026-05-04 16:40:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_admin` (`id_admin`);

--
-- Indexes for table `barang_selesai`
--
ALTER TABLE `barang_selesai`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `laporan_id` (`laporan_id`),
  ADD KEY `fk_selesai_admin` (`admin_id`);

--
-- Indexes for table `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_barang` (`kode_barang`),
  ADD KEY `idx_kode_barang` (`kode_barang`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_jenis` (`jenis_laporan`),
  ADD KEY `fk_laporan_mahasiswa` (`mahasiswa_id`),
  ADD KEY `fk_laporan_admin` (`admin_id`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nim` (`nim`),
  ADD KEY `idx_nim` (`nim`);

--
-- Indexes for table `riwayat_status`
--
ALTER TABLE `riwayat_status`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_laporan` (`laporan_id`),
  ADD KEY `fk_riwayat_admin` (`admin_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `barang_selesai`
--
ALTER TABLE `barang_selesai`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `laporan`
--
ALTER TABLE `laporan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `riwayat_status`
--
ALTER TABLE `riwayat_status`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang_selesai`
--
ALTER TABLE `barang_selesai`
  ADD CONSTRAINT `fk_selesai_admin` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_selesai_laporan` FOREIGN KEY (`laporan_id`) REFERENCES `laporan` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `laporan`
--
ALTER TABLE `laporan`
  ADD CONSTRAINT `fk_laporan_admin` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_laporan_mahasiswa` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `riwayat_status`
--
ALTER TABLE `riwayat_status`
  ADD CONSTRAINT `fk_riwayat_admin` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_riwayat_laporan` FOREIGN KEY (`laporan_id`) REFERENCES `laporan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
