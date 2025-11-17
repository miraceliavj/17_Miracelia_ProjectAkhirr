-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 17, 2025 at 04:17 AM
-- Server version: 8.0.43
-- PHP Version: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `beasiswa`
--

-- --------------------------------------------------------

--
-- Table structure for table `beasiswa`
--

CREATE TABLE `beasiswa` (
  `No` int NOT NULL,
  `Beasiswa` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `Penyelenggara` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `Dokumen_Pendukung` varchar(500) COLLATE utf8mb4_general_ci NOT NULL,
  `Periode` date NOT NULL,
  `Negara` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `Besar_beasiswa` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `beasiswa`
--

INSERT INTO `beasiswa` (`No`, `Beasiswa`, `Penyelenggara`, `Dokumen_Pendukung`, `Periode`, `Negara`, `Besar_beasiswa`) VALUES
(2, 'Garudas', 'KEMENDIKBUD', 'LoA', '2025-11-27', 'Luar negeri', 20),
(4, 'Lester B. Pearson', 'University of Toronto', 'LoA', '2025-11-28', 'Canada', 100),
(5, 'Jardine Scholarship', 'University of Oxford', 'LoA', '2025-11-30', 'UK', 100),
(6, 'Beasiswa Unggulan', 'Kemendikbud', 'IPK min 3.00', '2025-12-19', 'Dalam Negeri (PTN)', 100),
(7, 'Beasiswa Pendidikan Indonesia', 'Kemendiksaintek', 'LoA', '2025-11-30', 'Dalam Negeri (PTN)', 8);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `beasiswa`
--
ALTER TABLE `beasiswa`
  ADD PRIMARY KEY (`No`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `beasiswa`
--
ALTER TABLE `beasiswa`
  MODIFY `No` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
