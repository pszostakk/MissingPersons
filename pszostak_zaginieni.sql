-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 22, 2025 at 11:20 PM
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
-- Database: `pszostak_zaginieni`
--

-- --------------------------------------------------------

--
-- Table structure for table `missing_person`
--

CREATE TABLE `missing_person` (
  `id_person` int(11) NOT NULL,
  `img_path` varchar(10) NOT NULL,
  `img_name` varchar(50) NOT NULL,
  `date_add` datetime NOT NULL,
  `name` varchar(100) NOT NULL,
  `surname` varchar(100) NOT NULL,
  `birth_year` int(4) NOT NULL,
  `phone_number` int(9) NOT NULL,
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `missing_person`
--

INSERT INTO `missing_person` (`id_person`, `img_path`, `img_name`, `date_add`, `name`, `surname`, `birth_year`, `phone_number`, `id_user`) VALUES
(4, '2025-02-10', '4-3-768x1024.jpg', '2025-02-10 09:23:51', 'Igor', 'Zebala', 2011, 123456789, 1),
(10, '2025-02-16', 'czlowiek4.jpg', '2025-02-16 21:03:50', 'Jarek', 'Marek', 2012, 786582857, 2),
(12, '2025-02-22', 'czlowiek2.jpg', '2025-02-22 22:52:03', 'Marek', 'Marek', 1982, 567265865, 1),
(14, '2025-02-22', 'PrzerobionyObrazek.png', '2025-02-22 23:17:40', 'Tyler', 'Joseph', 1988, 123456789, 3);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `login` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `login`, `password`) VALUES
(1, 'pawel', '123'),
(2, 'Wiczka', '12345'),
(3, 'bomba', 'bomba123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `missing_person`
--
ALTER TABLE `missing_person`
  ADD PRIMARY KEY (`id_person`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `missing_person`
--
ALTER TABLE `missing_person`
  MODIFY `id_person` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
