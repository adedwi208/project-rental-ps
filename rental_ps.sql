-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 28, 2025 at 03:19 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rental_ps`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer_member`
--

CREATE TABLE `customer_member` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `member_category_id` int(11) DEFAULT NULL,
  `tanggal_daftar` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_member`
--

INSERT INTO `customer_member` (`id`, `user_id`, `member_category_id`, `tanggal_daftar`) VALUES
(1, 4, 1, '2025-12-09'),
(3, 10, 3, '2025-12-11'),
(4, 12, 1, '2025-12-11'),
(5, 13, 3, '2025-12-11'),
(6, 3, 1, '2025-12-11');

-- --------------------------------------------------------

--
-- Table structure for table `game`
--

CREATE TABLE `game` (
  `id` int(11) NOT NULL,
  `kode_game` varchar(20) DEFAULT NULL,
  `nama_game` varchar(100) DEFAULT NULL,
  `genre` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `game`
--

INSERT INTO `game` (`id`, `kode_game`, `nama_game`, `genre`, `created_at`) VALUES
(3, 'H001', 'FIFA 24', 'Sport', '2025-12-09 05:15:52'),
(5, 'U012', 'PES2025', 'Sport', '2025-12-11 14:27:52'),
(6, 'T009', 'COD Black Ops', 'Action', '2025-12-12 04:53:27'),
(7, 'I090', 'Need For Speed', 'Action', '2025-12-15 13:46:06'),
(8, 'L899', 'Assasin Creed', 'Action', '2025-12-15 13:46:28'),
(9, 'Q675', 'MotorGP25', 'Sport', '2025-12-15 13:46:51');

-- --------------------------------------------------------

--
-- Table structure for table `member_category`
--

CREATE TABLE `member_category` (
  `id` int(11) NOT NULL,
  `nama_member` varchar(50) DEFAULT NULL,
  `diskon` int(11) DEFAULT NULL,
  `benefit` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `member_category`
--

INSERT INTO `member_category` (`id`, `nama_member`, `diskon`, `benefit`) VALUES
(1, 'Silver', 5, 'Diskon 5%'),
(2, 'Gold', 7, 'Diskon 7%'),
(3, 'Platinum', 15, 'Diskon 15% + Free 1 Jam'),
(4, 'Dewa', 10, 'Diskon 10%'),
(5, 'Batang', 30, 'Diskon 30%'),
(6, 'Kayu', 40, 'Diskon 40%');

-- --------------------------------------------------------

--
-- Table structure for table `paket_rental`
--

CREATE TABLE `paket_rental` (
  `id` int(11) NOT NULL,
  `kode_paket` varchar(20) NOT NULL,
  `nama_paket` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `paket_rental`
--

INSERT INTO `paket_rental` (`id`, `kode_paket`, `nama_paket`, `harga`, `created_at`) VALUES
(4, 'JO-290', 'Paket Hemat', 50000, '2025-12-09 05:43:59'),
(5, 'JK-201', 'Paket Komplit', 250000, '2025-12-09 05:45:20'),
(6, 'JI-340', 'Paket Rakyat', 30000, '2025-12-09 05:45:36'),
(8, 'KJ-230', 'Paket Sesuai', 70000, '2025-12-15 13:58:39'),
(9, 'AR-768', 'Paket Ambyar', 15000, '2025-12-15 13:59:14'),
(10, 'ED-000', 'Paket Ghoib', 500000, '2025-12-15 13:59:41');

-- --------------------------------------------------------

--
-- Table structure for table `ps`
--

CREATE TABLE `ps` (
  `id` int(11) NOT NULL,
  `kode_ps` varchar(50) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `status` enum('available','maintenance','booked') NOT NULL DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `stok` int(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ps`
--

INSERT INTO `ps` (`id`, `kode_ps`, `nama`, `status`, `created_at`, `stok`) VALUES
(1, 'PS-01', 'PlayStation 3', 'available', '2025-12-08 13:09:43', 1),
(3, 'PS-03', 'PlayStation 3', 'available', '2025-12-08 13:09:43', 12),
(4, 'PS-04', 'PlayStation 4', 'available', '2025-12-08 13:09:43', 10),
(8, 'PS-12', 'PlayStation 5', 'available', '2025-12-11 14:09:03', 9);

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `kode_transaksi` varchar(80) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ps_id` int(11) NOT NULL,
  `paket_id` int(11) NOT NULL,
  `member_id` int(11) DEFAULT NULL,
  `tgl_rental` datetime NOT NULL,
  `tgl_selesai` datetime NOT NULL,
  `tgl_kembali` datetime DEFAULT NULL,
  `status` enum('ongoing','completed','cancelled') NOT NULL DEFAULT 'ongoing',
  `total_bayar` decimal(12,2) DEFAULT NULL,
  `denda` decimal(12,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `kode_transaksi`, `user_id`, `ps_id`, `paket_id`, `member_id`, `tgl_rental`, `tgl_selesai`, `tgl_kembali`, `status`, `total_bayar`, `denda`, `created_at`) VALUES
(5, 'TRX-693d56de8102b', 3, 3, 4, NULL, '2025-12-13 19:03:00', '2025-12-14 19:03:00', '2025-12-17 11:04:43', 'completed', 100000.00, 0.00, '2025-12-13 06:06:54'),
(6, 'TRX-693d580486497', 4, 1, 6, NULL, '2025-12-12 19:11:00', '2025-12-10 19:11:00', '2025-12-17 11:04:39', 'completed', NULL, 0.00, '2025-12-13 06:11:48'),
(10, 'TRX-20251217094132', 3, 1, 5, NULL, '2025-12-17 15:40:00', '2025-12-18 15:40:00', '2025-12-17 11:04:42', 'completed', 2880000.00, 0.00, '2025-12-17 08:41:32'),
(11, 'TRX-20251217094205', 20, 8, 5, NULL, '2025-12-17 15:41:00', '2025-12-18 15:42:00', '2025-12-17 11:04:44', 'completed', 2882000.00, 0.00, '2025-12-17 08:42:05'),
(15, 'TRX-20251217103247', 10, 4, 5, 3, '2025-12-17 16:32:00', '2025-12-17 16:32:00', '2025-12-17 11:04:44', 'completed', 212500.00, 0.00, '2025-12-17 09:32:47'),
(16, 'TRX-20251217104702', 4, 1, 4, 1, '2025-12-17 16:46:00', '2025-12-18 16:46:00', '2025-12-17 11:04:43', 'completed', 47500.00, 0.00, '2025-12-17 09:47:02'),
(17, 'TRX-20251217110925', 10, 4, 5, 3, '2025-12-17 17:09:00', '2025-12-17 17:09:00', '2025-12-17 11:09:51', 'completed', 212500.00, 0.00, '2025-12-17 10:09:25'),
(18, 'TRX-20251217111140', 4, 1, 5, 1, '2025-12-17 17:11:00', '2025-12-18 17:11:00', '2025-12-17 11:56:26', 'completed', 237500.00, 0.00, '2025-12-17 10:11:40'),
(21, 'TRX-20251217120202', 4, 1, 5, 1, '2025-12-17 18:01:00', '0000-00-00 00:00:00', '2025-12-17 12:03:18', 'completed', 237500.00, 0.00, '2025-12-17 11:02:02'),
(25, 'TRX-20251217121019', 8, 4, 5, NULL, '2025-12-17 18:10:00', '0000-00-00 00:00:00', '2025-12-17 12:32:32', 'completed', 250000.00, 0.00, '2025-12-17 11:10:19'),
(26, 'TRX-20251217121550', 17, 4, 4, NULL, '2025-12-17 18:15:00', '0000-00-00 00:00:00', '2025-12-17 12:18:47', 'completed', 50000.00, 0.00, '2025-12-17 11:15:50'),
(27, 'TRX-20251217124445', 13, 3, 10, 3, '2025-12-17 18:44:00', '2025-12-17 12:46:34', NULL, 'completed', 425000.00, 0.00, '2025-12-17 11:44:45'),
(28, 'TRX-20251217141720', 20, 3, 5, NULL, '2025-12-17 20:17:00', '2025-12-18 16:00:25', NULL, 'completed', 250000.00, 0.00, '2025-12-17 13:17:20'),
(29, 'TRX-20251221142506', 18, 1, 4, NULL, '2025-12-21 20:25:00', '2025-12-23 06:53:16', NULL, 'completed', 50000.00, 0.00, '2025-12-21 13:25:06'),
(30, 'TRX-20251223065733', 3, 1, 5, 1, '2025-12-23 12:57:00', '2025-12-23 07:10:20', NULL, 'completed', 237500.00, 0.00, '2025-12-23 05:57:33'),
(31, 'TRX-20251223070959', 3, 4, 5, 1, '2025-12-23 13:09:00', '2025-12-24 18:44:06', NULL, 'completed', 237500.00, 0.00, '2025-12-23 06:09:59');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `member_id` int(11) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `phone`, `member_id`, `password`, `created_at`) VALUES
(3, 'ade', '0834234745845', 1, '$2y$10$I5cOhpGBmS1KV4hPtAYA4eD6E0YQ1as2caUI5CmIQSa20dfpcYHlu', '2025-12-08 12:52:15'),
(4, 'karamoy', '0863423842384', 1, '$2y$10$E4VLae0BqsG2oyfoE5L6mOGTZalZrys4OGRXK1PfbMifc1cPgKKS2', '2025-12-09 05:16:38'),
(8, 'dwi', '08764534223', NULL, '$2y$10$EGc8INeuIj5rLzuerWv/rO8XMocFrXIkMfsGdsquVRkjTTTgNNzIe', '2025-12-09 09:49:54'),
(9, 'rama', '08957623876', NULL, '$2y$10$HnaOYtxLRx0i6txuKu6AL.G3MARXy7KNN9FLtWiFhiurD3lI1CFKC', '2025-12-09 10:38:34'),
(10, 'tama', '0872651216', 3, '$2y$10$m5r8oueutJROnFMYw78DXuMXoUVB9Po1ZKOrmx2Mp/kZNcuTcGloi', '2025-12-09 10:39:02'),
(12, 'ratih', '0834234234', 1, '$2y$10$Q9cZqrOJesPmEyeLE7809u0a5IBs7kqP7fnNXRJrjNEMd5Q/3k0A6', '2025-12-11 09:01:20'),
(13, 'gagah', '00438542385', 3, '$2y$10$F5aCOMsd1jaUKQENvLD2PurFoBGjnJDkJklO6xElao6HBceOpkWbu', '2025-12-11 09:02:53'),
(17, 'jamal', '095835342323', NULL, '$2y$10$UMsDdQytwn8LdLfBolXMTOWmERN2eKv5KvZXzs/OMnjzSqyvmIJnS', '2025-12-16 04:24:23'),
(18, 'alfan', '08764523123', NULL, '$2y$10$gTbv12yQVk2ZGDhjLfqF7uUnmadLGcflSVkwvh4PWL/cd7gU5W3AO', '2025-12-16 05:36:02'),
(20, 'juju', '0895762312', NULL, '$2y$10$Efg6.cho7ZTMpkTsoQ27ruEzaPs0Hc/V2I00IKt3Z2pbXB/U9Eooy', '2025-12-17 08:08:30');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer_member`
--
ALTER TABLE `customer_member`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `game`
--
ALTER TABLE `game`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `member_category`
--
ALTER TABLE `member_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `paket_rental`
--
ALTER TABLE `paket_rental`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ps`
--
ALTER TABLE `ps`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_ps` (`kode_ps`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_transaksi` (`kode_transaksi`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `ps_id` (`ps_id`),
  ADD KEY `paket_id` (`paket_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customer_member`
--
ALTER TABLE `customer_member`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `game`
--
ALTER TABLE `game`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `member_category`
--
ALTER TABLE `member_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `paket_rental`
--
ALTER TABLE `paket_rental`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `ps`
--
ALTER TABLE `ps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`ps_id`) REFERENCES `ps` (`id`),
  ADD CONSTRAINT `transaksi_ibfk_3` FOREIGN KEY (`paket_id`) REFERENCES `paket_rental` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
