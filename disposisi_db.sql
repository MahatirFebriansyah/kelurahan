-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2025 at 06:21 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `disposisi_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `disposisi`
--

CREATE TABLE `disposisi` (
  `id` int(11) NOT NULL,
  `id_surat` int(11) NOT NULL,
  `nomor_surat` varchar(100) DEFAULT NULL,
  `dari` varchar(50) NOT NULL,
  `kepada` varchar(50) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'menunggu_sekre',
  `diteruskan_ke` varchar(50) DEFAULT NULL,
  `tanggal_disposisi` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `disposisi`
--

INSERT INTO `disposisi` (`id`, `id_surat`, `nomor_surat`, `dari`, `kepada`, `catatan`, `status`, `diteruskan_ke`, `tanggal_disposisi`) VALUES
(41, 33, '99/14/22B', '', 'sekretaris', 'KERJAKAN YA SEKRE!!>>>>>>>>>>>>>', 'selesai_sekre', NULL, '2025-11-26 15:52:35'),
(42, 34, '99/14/13', '', 'kasi_kesra', 'KERJAKAN jgn gaji buta\r\n', 'selesai', NULL, '2025-11-26 15:53:16'),
(43, 35, '75656', '', 'kasi_ekbang', 'jgsdhsgdhjshd', 'selesai', NULL, '2025-11-26 16:49:56'),
(44, 36, '2KD/7HF/KJH', '', 'kasi_pemerintahan', 'abcdefg', 'selesai', NULL, '2025-11-26 16:53:01'),
(45, 39, '2KD/7HF/KJH', '', 'kasi_pemerintahan', 'cek cek', 'diteruskan_kasi', NULL, '2025-11-26 18:20:24'),
(46, 38, 'w22', '', 'sekretaris', 'dada', 'selesai_sekre', NULL, '2025-11-26 19:04:24');

-- --------------------------------------------------------

--
-- Table structure for table `disposisi_keluar`
--

CREATE TABLE `disposisi_keluar` (
  `id` int(11) NOT NULL,
  `tanggal_keluar` datetime NOT NULL,
  `dari` varchar(255) NOT NULL,
  `nomor_surat` varchar(100) NOT NULL,
  `tanggal_surat` date DEFAULT NULL,
  `kepada` varchar(255) NOT NULL,
  `catatan` text NOT NULL,
  `file_surat` varchar(255) NOT NULL,
  `dibuat_oleh` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `disposisi_keluar`
--

INSERT INTO `disposisi_keluar` (`id`, `tanggal_keluar`, `dari`, `nomor_surat`, `tanggal_surat`, `kepada`, `catatan`, `file_surat`, `dibuat_oleh`) VALUES
(4, '2025-11-26 08:54:11', 'icala goblok', '12', '2025-11-21', 'camat', 'emang goblok', 'LA6_Micko Arya Pradiva_4IA02_compressed.pdf', 'admin'),
(5, '2025-11-26 11:04:13', 'test 2', '1', '2025-11-07', 'lurah', 'fefefe', 'Feature_List_QA.docx', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `surat_masuk`
--

CREATE TABLE `surat_masuk` (
  `id` int(11) NOT NULL,
  `dari` varchar(255) DEFAULT NULL,
  `tanggal_surat` date DEFAULT NULL,
  `file_surat` varchar(255) DEFAULT NULL,
  `tanggal_upload` date DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'baru'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `surat_masuk`
--

INSERT INTO `surat_masuk` (`id`, `dari`, `tanggal_surat`, `file_surat`, `tanggal_upload`, `status`) VALUES
(33, 'universitas gunadarma', '2025-11-13', '1764147103_LA6_Micko Arya Pradiva_4IA02_compressed.pdf', '2025-11-26', 'dari_lurah'),
(34, 'mana kek', '2025-11-22', '1764147167_LA6_Micko Arya Pradiva_4IA02_compressed.pdf', '2025-11-26', 'dari_lurah'),
(35, 'hjdshg', '2025-11-06', '1764149627_LA6_Micko Arya Pradiva_4IA02_compressed.pdf', '2025-11-26', 'dari_lurah'),
(36, 'dari ical', '2025-11-17', '1764150724_surat izin Mahatir Febriansyah_4IA02.pdf', '2025-11-26', 'dari_lurah'),
(37, 'aadawdawfaw', '2025-11-08', '1764150980_Feature_List_QA.docx', '2025-10-30', 'baru'),
(38, 'test 1', '2025-11-14', '1764154490_1764150980_Feature_List_QA.docx', '2025-12-06', 'dari_lurah'),
(39, 'dari mana tau', '2025-11-07', '1764156001_surat izin Mahatir Febriansyah_4IA02.pdf', '2025-11-19', 'dari_lurah');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','lurah','sekre','kasie') NOT NULL,
  `name` varchar(150) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `name`) VALUES
(1, 'admin', 'admin123', 'admin', 'Admin'),
(2, 'lurah', 'lurah123', 'lurah', 'Lurah'),
(3, 'sekre', 'sekre123', 'sekre', 'Sekretaris'),
(4, 'kasie', 'kasie123', 'kasie', 'Kepala Seksi');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `disposisi`
--
ALTER TABLE `disposisi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_surat` (`id_surat`);

--
-- Indexes for table `disposisi_keluar`
--
ALTER TABLE `disposisi_keluar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `disposisi`
--
ALTER TABLE `disposisi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `disposisi_keluar`
--
ALTER TABLE `disposisi_keluar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `disposisi`
--
ALTER TABLE `disposisi`
  ADD CONSTRAINT `disposisi_ibfk_1` FOREIGN KEY (`id_surat`) REFERENCES `surat_masuk` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
