-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 07, 2024 at 03:41 PM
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
-- Database: `golearn`
--

-- --------------------------------------------------------

--
-- Table structure for table `daftar_akun`
--

CREATE TABLE `daftar_akun` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `daftar_akun`
--

INSERT INTO `daftar_akun` (`id`, `nama_lengkap`, `email`, `password`) VALUES
(1, 'Muhammad Setiawan Wibisono', 'wibi12345@gmail.com', '$2y$10$XRcHV8NyzOf/zetetMDud.Lfn39//JOuC.ok/tsA/2.'),
(2, 'Rezan Putra', 'rejanganteng@gmail.com', '$2y$10$BPN.W47C0d.WCoI2E8slOuNjVT3a4uMCCacHnnqdfmX'),
(3, 'Muhamad Pandu', 'panduganteng@gmail.com', '$2y$10$5o798WqUE0pdV5pxzrvzguv3U0mwYT556HwgzdK/B2.'),
(4, 'Fernanda Pranata', 'fernanda123@gmail.com', '$2y$10$O.FasjITLrMrya73oa4wY./2Yp95dJfMMgzrMycMrb3'),
(5, 'Rejan Bule', 'rejanbule123@gmail.com', '$2y$10$b3T69SI0ruKDHRRFowHRwuod08Lkze/b.TC.k0tHd7T');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `daftar_akun`
--
ALTER TABLE `daftar_akun`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `daftar_akun`
--
ALTER TABLE `daftar_akun`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
