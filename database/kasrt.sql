-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 25, 2025 at 01:28 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kasrt`
--

-- --------------------------------------------------------

--
-- Table structure for table `data_kas`
--

CREATE TABLE `data_kas` (
  `idKas` int NOT NULL,
  `idWarga` int DEFAULT NULL,
  `keterangan` varchar(100) NOT NULL,
  `tanggal` date NOT NULL,
  `jumlah` varchar(50) NOT NULL,
  `jenis` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
;

--
-- Dumping data for table `data_kas`
--

INSERT INTO `data_kas` (`idKas`, `idWarga`, `keterangan`, `tanggal`, `jumlah`, `jenis`) VALUES
(1, NULL, 'Beli Printer L5190', '2021-07-01', '3750000', 'keluar'),
(2, NULL, 'Iuran warga mingguan', '2021-07-01', '5900000', 'masuk'),
(3, NULL, 'iuran warga bulanan', '2021-07-03', '7800000', 'masuk'),
(4, NULL, 'pembelian dispenser', '2021-07-04', '560000', 'keluar'),
(5, NULL, 'pembelian atk', '2021-07-04', '100000', 'keluar'),
(6, NULL, 'Lomba agustus', '2021-07-14', '3000000', 'keluar'),
(7, NULL, 'dansa desa', '2025-08-25', '100000', 'masuk'),
(8, NULL, 'Dana Desa', '2025-08-25', '10000000', 'masuk'),
(9, NULL, 'tes', '2025-08-25', '120000', 'keluar'),
(15, 3, 'Pembayaran kas warga', '2025-08-25', '12000', 'masuk');

-- --------------------------------------------------------

--
-- Table structure for table `data_kas_backup`
--

CREATE TABLE `data_kas_backup` (
  `idKas` int NOT NULL DEFAULT '0',
  `keterangan` varchar(100) NOT NULL,
  `tanggal` date NOT NULL,
  `jumlah` varchar(50) NOT NULL,
  `jenis` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
;

--
-- Dumping data for table `data_kas_backup`
--

INSERT INTO `data_kas_backup` (`idKas`, `keterangan`, `tanggal`, `jumlah`, `jenis`) VALUES
(30000001, 'Beli Printer L5190', '2021-07-01', '3750000', 'keluar'),
(30000002, 'Iuran warga mingguan', '2021-07-01', '5900000', 'masuk'),
(30000003, 'iuran warga bulanan', '2021-07-03', '7800000', 'masuk'),
(30000004, 'pembelian dispenser', '2021-07-04', '560000', 'keluar'),
(30000005, 'pembelian atk', '2021-07-04', '100000', 'keluar'),
(30000006, 'Lomba agustus', '2021-07-14', '3000000', 'keluar'),
(30000007, 'dansa desa', '2025-08-25', '100000', 'masuk'),
(30000008, 'Dana Desa', '2025-08-25', '10000000', 'masuk'),
(30000009, 'tes', '2025-08-25', '120000', 'keluar');

-- --------------------------------------------------------

--
-- Table structure for table `data_warga`
--

CREATE TABLE `data_warga` (
  `idWarga` int NOT NULL,
  `nik` varchar(50) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `jekel` varchar(20) NOT NULL,
  `tempat_lahir` varchar(20) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
;

--
-- Dumping data for table `data_warga`
--

INSERT INTO `data_warga` (`idWarga`, `nik`, `nama`, `jekel`, `tempat_lahir`, `tanggal_lahir`, `alamat`) VALUES
(1, '111222333444555', 'Yohan Riki', 'laki-laki', 'Pati', '1996-10-16', 'Cilincing, Jakarta Utara'),
(3, '222333111444555', 'Ahmad Sidiq', 'laki-laki', 'Semarang', '1995-02-10', 'bekasi utara'),
(4, '1112221113334444', 'Echa Jesica', 'perempuan', 'Yogyakarta', '2000-02-16', 'bekasi utara'),
(5, '111222111222444', 'Rudi Hidayat', 'laki-laki', 'Pati', '1999-06-09', 'Jakarta Utara'),
(6, '333222111444555', 'Elisabet', 'perempuan', 'Semarang', '2001-06-07', 'Jakarta Utara');

-- --------------------------------------------------------

--
-- Table structure for table `tabel_kredit`
--

CREATE TABLE `tabel_kredit` (
  `id` int NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `jumlah` decimal(10,2) NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int NOT NULL,
  `user` varchar(20) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(150) NOT NULL,
  `img` varchar(50) NOT NULL,
  `is_active` tinyint NOT NULL,
  `role_id` tinyint NOT NULL,
  `email` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `user`, `username`, `password`, `img`, `is_active`, `role_id`, `email`) VALUES
(3, 'Administrator', 'admin', '$2y$10$6v.9Z.2QHCs9yZxgCM5.cu3L0ltG.8/5ma5Fs5vr6KS9yQnNjg/M2', 'admin.png', 1, 1, 'admin@admin.com'),
(4, 'Avika', 'avika', '$2y$10$n1JUiMg.S9rGMCa7PJ0H5ufetAts4n96tK.5jsyvkMaNO9wj.qoqW', 'user3.png', 1, 2, 'avika@gmail.com'),
(5, 'Audia', 'audia', '$2y$10$Eehpk2YyoS7agkOHMMtw0eF/WUmudl8gGRjpVNRXH/qH/MQxN.A72', 'user2.png', 1, 3, 'audia@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `user_role`
--

CREATE TABLE `user_role` (
  `id` int NOT NULL,
  `role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
;

--
-- Dumping data for table `user_role`
--

INSERT INTO `user_role` (`id`, `role`) VALUES
(1, 'Admin'),
(2, 'RT'),
(3, 'Bendahara');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `data_kas`
--
ALTER TABLE `data_kas`
  ADD PRIMARY KEY (`idKas`);

--
-- Indexes for table `data_warga`
--
ALTER TABLE `data_warga`
  ADD PRIMARY KEY (`idWarga`);

--
-- Indexes for table `tabel_kredit`
--
ALTER TABLE `tabel_kredit`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `user_role`
--
ALTER TABLE `user_role`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `data_kas`
--
ALTER TABLE `data_kas`
  MODIFY `idKas` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `data_warga`
--
ALTER TABLE `data_warga`
  MODIFY `idWarga` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tabel_kredit`
--
ALTER TABLE `tabel_kredit`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user_role`
--
ALTER TABLE `user_role`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
