-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2026 at 05:44 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_microjob_lokal`
--

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi_kategori` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `deskripsi_kategori`) VALUES
(1, 'Desain Grafis', 'Pembuatan logo, poster, banner UMKM, dan desain kemasan'),
(2, 'Pengelolaan Media Sosial', 'Pembuatan konten Instagram/TikTok dan admin sosmed harian'),
(3, 'Bantuan Operasional Harian', 'Bantuan jaga stand bazaar, packing barang, dan input data');

-- --------------------------------------------------------

--
-- Table structure for table `lamaran`
--

CREATE TABLE `lamaran` (
  `id_lamaran` int(11) NOT NULL,
  `id_lowongan` int(11) NOT NULL,
  `id_freelancer` int(11) NOT NULL,
  `catatan_penawaran` text NOT NULL,
  `status_lamaran` enum('menunggu','diterima','ditolak') NOT NULL DEFAULT 'menunggu',
  `tanggal_lamar` timestamp NOT NULL DEFAULT current_timestamp(),
  `tanggal_selesai` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lamaran`
--

INSERT INTO `lamaran` (`id_lamaran`, `id_lowongan`, `id_freelancer`, `catatan_penawaran`, `status_lamaran`, `tanggal_lamar`, `tanggal_selesai`) VALUES
(1, 1, 3, 'Saya berpengalaman mendesain banner UMKM F&B, siap selesai dalam 1 hari.', 'menunggu', '2026-12-17 16:07:09', NULL),
(2, 2, 2, 'Saya domisili dekat lokasi dan biasa menjaga booth event kuliner.', 'diterima', '2026-12-17 16:07:09', '2025-05-25 18:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `lowongan`
--

CREATE TABLE `lowongan` (
  `id_lowongan` int(11) NOT NULL,
  `id_pemberi_kerja` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `judul_pekerjaan` varchar(150) NOT NULL,
  `deskripsi_tugas` text NOT NULL,
  `lokasi` varchar(150) NOT NULL,
  `tenggat_waktu` date NOT NULL,
  `nominal_upah` decimal(12,2) NOT NULL,
  `status_lowongan` enum('terbuka','sedang_dikerjakan','selesai') NOT NULL DEFAULT 'terbuka',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lowongan`
--

INSERT INTO `lowongan` (`id_lowongan`, `id_pemberi_kerja`, `id_kategori`, `judul_pekerjaan`, `deskripsi_tugas`, `lokasi`, `tenggat_waktu`, `nominal_upah`, `status_lowongan`, `created_at`) VALUES
(1, 1, 1, 'Desain Banner Promo Kopi Akhir Pekan', 'Membuat 2 desain banner ukuran 1x2m untuk promo akhir pekan kedai kopi.', 'Cempaka Putih, Jakarta Pusat', '2025-05-20', 150000.00, 'terbuka', '2026-12-17 16:07:09'),
(2, 1, 3, 'Helper Jaga Booth Event Kuliner (1 Hari)', 'Membantu melayani pembeli dan merapikan stok di booth bazar kampus.', 'Cempaka Putih, Jakarta Pusat', '2025-05-25', 200000.00, 'selesai', '2026-12-17 16:07:09');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('pemberi_kerja','freelancer') NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat_lokasi` varchar(150) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama_lengkap`, `email`, `password`, `role`, `no_hp`, `alamat_lokasi`, `created_at`) VALUES
(1, 'Warung Kopi Nusantara', 'kopinusantara@gmail.com', '$2y$10$contohhashpassword1', 'pemberi_kerja', '081234567890', 'Cempaka Putih, Jakarta Pusat', '2026-12-17 16:07:09'),
(2, 'Budi Santoso', 'budi.freelance@gmail.com', '$2y$10$contohhashpassword2', 'freelancer', '085678912345', 'Kemayoran, Jakarta Pusat', '2026-12-17 16:07:09'),
(3, 'Siti Aminah', 'siti.desain@gmail.com', '$2y$10$contohhashpassword3', 'freelancer', '087812345678', 'Rawamangun, Jakarta Timur', '2026-12-17 16:07:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `lamaran`
--
ALTER TABLE `lamaran`
  ADD PRIMARY KEY (`id_lamaran`),
  ADD KEY `fk_lamaran_lowongan` (`id_lowongan`),
  ADD KEY `fk_lamaran_freelancer` (`id_freelancer`);

--
-- Indexes for table `lowongan`
--
ALTER TABLE `lowongan`
  ADD PRIMARY KEY (`id_lowongan`),
  ADD KEY `fk_lowongan_user` (`id_pemberi_kerja`),
  ADD KEY `fk_lowongan_kategori` (`id_kategori`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `lamaran`
--
ALTER TABLE `lamaran`
  MODIFY `id_lamaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `lowongan`
--
ALTER TABLE `lowongan`
  MODIFY `id_lowongan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `lamaran`
--
ALTER TABLE `lamaran`
  ADD CONSTRAINT `fk_lamaran_freelancer` FOREIGN KEY (`id_freelancer`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_lamaran_lowongan` FOREIGN KEY (`id_lowongan`) REFERENCES `lowongan` (`id_lowongan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `lowongan`
--
ALTER TABLE `lowongan`
  ADD CONSTRAINT `fk_lowongan_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_lowongan_user` FOREIGN KEY (`id_pemberi_kerja`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
