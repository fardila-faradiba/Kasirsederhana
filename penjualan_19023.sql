-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 11, 2024 at 01:19 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `penjualan_19023`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbadmin_19023`
--

CREATE TABLE `tbadmin_19023` (
  `idadmin` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `namalengkap` varchar(50) NOT NULL,
  `password` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbadmin_19023`
--

INSERT INTO `tbadmin_19023` (`idadmin`, `username`, `namalengkap`, `password`) VALUES
(1, '088227629197', 'fardila faradiba', 'e10adc3949ba59abbe56e057f20f883e');

-- --------------------------------------------------------

--
-- Table structure for table `tbbarang_19023`
--

CREATE TABLE `tbbarang_19023` (
  `idbarang` int NOT NULL,
  `namabarang` varchar(50) NOT NULL,
  `hargabarang` int NOT NULL,
  `satuan` varchar(20) NOT NULL,
  `stokbarang` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbbarang_19023`
--

INSERT INTO `tbbarang_19023` (`idbarang`, `namabarang`, `hargabarang`, `satuan`, `stokbarang`) VALUES
(4, 'Penggaris', 3000, 'pcs', 25),
(5, 'Penghapus', 3000, 'pcs', 55),
(6, 'Buku Gambar', 4000, 'pcs', 35),
(7, 'Stabilo', 7000, 'pcs', 30),
(8, 'Pensil', 3000, 'pcs', 20);

-- --------------------------------------------------------

--
-- Table structure for table `tbkasir_19023`
--

CREATE TABLE `tbkasir_19023` (
  `idkasir` int NOT NULL,
  `namakasir` varchar(50) NOT NULL,
  `alamat` text NOT NULL,
  `notelp` varchar(15) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbkasir_19023`
--

INSERT INTO `tbkasir_19023` (`idkasir`, `namakasir`, `alamat`, `notelp`, `password`) VALUES
(1, 'Fara', 'Kalipelus, RT03/RW04, Kec.Purwanegara', '089697864569', '6913c9d02ce0a92180dd76d089dc1022'),
(4, 'wiwin', 'pucungbedug', '0827526267', 'e10adc3949ba59abbe56e057f20f883e'),
(5, 'fista', 'gelang', '0823536345', '5e36941b3d856737e81516acd45edc50'),
(6, 'riska', 'gumiwang', '0987654326', 'e10adc3949ba59abbe56e057f20f883e');

-- --------------------------------------------------------

--
-- Table structure for table `tbpenjualan_19023`
--

CREATE TABLE `tbpenjualan_19023` (
  `idpenjualan` int NOT NULL,
  `tgltransaksi` date NOT NULL,
  `waktutransaksi` time NOT NULL,
  `idbarang` int NOT NULL,
  `jmlbarang` int NOT NULL,
  `totalharga` int NOT NULL,
  `idkasir` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbadmin_19023`
--
ALTER TABLE `tbadmin_19023`
  ADD PRIMARY KEY (`idadmin`);

--
-- Indexes for table `tbbarang_19023`
--
ALTER TABLE `tbbarang_19023`
  ADD PRIMARY KEY (`idbarang`);

--
-- Indexes for table `tbkasir_19023`
--
ALTER TABLE `tbkasir_19023`
  ADD PRIMARY KEY (`idkasir`);

--
-- Indexes for table `tbpenjualan_19023`
--
ALTER TABLE `tbpenjualan_19023`
  ADD PRIMARY KEY (`idpenjualan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbadmin_19023`
--
ALTER TABLE `tbadmin_19023`
  MODIFY `idadmin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbbarang_19023`
--
ALTER TABLE `tbbarang_19023`
  MODIFY `idbarang` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbkasir_19023`
--
ALTER TABLE `tbkasir_19023`
  MODIFY `idkasir` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbpenjualan_19023`
--
ALTER TABLE `tbpenjualan_19023`
  MODIFY `idpenjualan` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
