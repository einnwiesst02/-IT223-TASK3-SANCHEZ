-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 05, 2026 at 05:56 AM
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
-- Database: `functions`
--

-- --------------------------------------------------------

--
-- Table structure for table `demonstrate_functions`
--

CREATE TABLE `demonstrate_functions` (
  `Id` int(11) NOT NULL,
  `first_name` varchar(20) NOT NULL,
  `last_name` varchar(20) NOT NULL,
  `Birthdate` varchar(11) NOT NULL,
  `code_name` varchar(20) NOT NULL,
  `rank` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `demonstrate_functions`
--

INSERT INTO `demonstrate_functions` (`Id`, `first_name`, `last_name`, `Birthdate`, `code_name`, `rank`, `email`) VALUES
(1, 'Scent', 'Phantom', '04-07-2004', 'SCENT-X', 'Assassin', 'scent@gmail.com'),
(2, 'Hitler', 'Parody', '06-23-2003', 'IRON-CROSS', 'Villain', 'hitlerrpg@gmail.com'),
(3, 'Ferb', 'Flynn', '01-01-2000', 'ENGINEER', 'Inventor', 'ferbercat@gmail.com'),
(4, 'Naruto', 'Uzumaki', '03-06-1999', 'NINE TAILS', 'Ninja', 'nauto@gmail.com'),
(5, 'Lilo', 'Pelekai', '12-12-2024', 'OHANA', 'Explorer', 'hanalulu@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `demonstrate_functions`
--
ALTER TABLE `demonstrate_functions`
  ADD PRIMARY KEY (`Id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `demonstrate_functions`
--
ALTER TABLE `demonstrate_functions`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
