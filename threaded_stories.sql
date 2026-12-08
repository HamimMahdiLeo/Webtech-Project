-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2026 at 03:34 PM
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
-- Database: `threaded stories`
--

-- --------------------------------------------------------

--
-- Table structure for table `added_jerseys`
--

CREATE TABLE `added_jerseys` (
  `id` int(11) NOT NULL,
  `team_name` varchar(120) NOT NULL,
  `kit_type` varchar(40) NOT NULL,
  `quantity_s` int(11) DEFAULT 0,
  `quantity_m` int(11) DEFAULT 0,
  `quantity_l` int(11) DEFAULT 0,
  `quantity_xl` int(11) DEFAULT 0,
  `quantity_xxl` int(11) DEFAULT 0,
  `price` int(11) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `tag` varchar(60) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `added_jerseys`
--

INSERT INTO `added_jerseys` (`id`, `team_name`, `kit_type`, `quantity_s`, `quantity_m`, `quantity_l`, `quantity_xl`, `quantity_xxl`, `price`, `caption`, `tag`, `image_path`, `created_at`) VALUES
(1, 'FC Barcelona', 'Home', 12, 12, 24, 24, 8, 1200, 'FC Barcelona 2026-27 Home kit', 'CLUB COLLECTION', 'uploads/kit_1796325374.webp', '2026-12-03 19:16:14'),
(2, 'FC Barcelona', 'Away', 8, 8, 20, 20, 10, 1200, 'FC Barcelona 2026-27 Away kit', 'CLUB COLLECTION', 'uploads/kit_1796325466.webp', '2026-12-03 19:17:46'),
(3, 'England', 'Retro', 6, 10, 20, 20, 10, 1400, 'England 1998 Home Retro kit', 'RETRO', 'uploads/kit_1796325537.webp', '2026-12-03 19:18:57'),
(4, 'Brazil', 'Home', 10, 10, 10, 10, 10, 1250, 'Brazil 2026-27 Home kit', 'WORLD CUP COLLECTION', 'uploads/kit_1796325574.webp', '2026-12-03 19:19:34'),
(5, 'Dortmund', 'Home', 10, 10, 10, 10, 10, 1200, 'Borussia Dortmund 2026-27 Home kit', 'CLUB COLLECTION', 'uploads/kit_1796325609.webp', '2026-12-03 19:20:09'),
(6, 'Argentina', 'Special Edition', 0, 10, 30, 30, 20, 1500, 'Argentina LM10 Special Edition Kit', 'TRENDING', 'uploads/kit_1796325658.webp', '2026-12-03 19:20:58'),
(7, 'Portugal', 'Home', 0, 10, 10, 8, 0, 1200, 'Portugal 2026-27 Home kit', 'WORLD CUP COLLECTION', 'uploads/kit_1796325953.webp', '2026-12-03 19:25:53'),
(8, 'Portugal', 'Away', 8, 10, 10, 10, 10, 1200, 'Portugal 2026-27 Away Kit', 'WORLD CUP COLLECTION', 'uploads/kit_1796326049.webp', '2026-12-03 19:27:29'),
(9, 'AC Milan', 'Home', 20, 20, 20, 20, 20, 1200, 'AC Milan 2026-27 Home kit', 'CLUB COLLECTION', 'uploads/kit_1796326963.webp', '2026-12-03 19:42:43'),
(10, 'AC Milan', 'Away', 10, 20, 30, 20, 20, 1200, 'AC Milan 2026-27 Away kit', 'CLUB COLLECTION', 'uploads/kit_1796327001.webp', '2026-12-03 19:43:21'),
(11, 'Spain', 'Home', 10, 10, 10, 10, 10, 1200, 'Spain 2026-27 Home kit', 'WORLD CUP COLLECTION', 'uploads/kit_1796327068.webp', '2026-12-03 19:44:29'),
(12, 'Al-Nassr FC', 'Home', 20, 20, 20, 20, 20, 1200, 'Al-Nassr FC 2025-26 Home kit', 'CLUB COLLECTION', 'uploads/kit_1796327147.png', '2026-12-03 19:45:47'),
(13, 'Manchester United', 'Away', 10, 10, 10, 10, 10, 1200, 'Manchester United 2026-27 Away kit', 'CLUB COLLECTION', 'uploads/kit_1796327197.webp', '2026-12-03 19:46:37'),
(14, 'France', 'Away', 10, 10, 10, 10, 10, 1200, 'France 2026-27 Away kit', 'WORLD CUP COLLECTION', 'uploads/kit_1796327236.webp', '2026-12-03 19:47:16'),
(15, 'Manchester United', 'Home', 10, 10, 10, 10, 10, 1200, 'Manchester United 2026-27 Home kit', 'CLUB COLLECTION', 'uploads/kit_1796484731.webp', '2026-12-05 15:32:11'),
(16, 'Germany', 'Away', 20, 20, 20, 20, 20, 1200, 'Germany 2026-27 Away kit', 'WORLD CUP COLLECTION', 'uploads/kit_1796485321.webp', '2026-12-05 15:42:01'),
(17, 'Norway', 'Away', 20, 20, 30, 40, 30, 1200, 'Norway 2026-27 Away kit', 'WORLD CUP COLLECTION', 'uploads/kit_1796485349.webp', '2026-12-05 15:42:29'),
(19, 'Portugal', '3rd kit', 30, 30, 50, 50, 40, 1200, 'Portugal 2026-27 3rd kit', 'WORLD CUP COLLECTION', 'uploads/kit_1796485625.webp', '2026-12-05 15:47:05'),
(20, 'FC Barcelona', 'Retro', 30, 30, 50, 50, 40, 1400, 'FC Barcelona 125th Anniversary Special Kit', 'RETRO', 'uploads/kit_1796486190.webp', '2026-12-05 15:56:30'),
(21, 'Chelsea', 'Home', 20, 20, 20, 20, 20, 1200, 'Chelsea 2026-27 Home kit', 'CLUB COLLECTION', 'uploads/kit_1796538327.webp', '2026-12-06 06:25:27');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `email` varchar(120) NOT NULL,
  `address` text NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rider`
--

CREATE TABLE `rider` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `email` varchar(120) NOT NULL,
  `address` text NOT NULL,
  `nid` varchar(25) NOT NULL,
  `blood_group` varchar(10) NOT NULL,
  `vehicle_type` varchar(20) NOT NULL,
  `bike_number` varchar(50) DEFAULT NULL,
  `operating_area` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `added_jerseys`
--
ALTER TABLE `added_jerseys`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `rider`
--
ALTER TABLE `rider`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `added_jerseys`
--
ALTER TABLE `added_jerseys`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rider`
--
ALTER TABLE `rider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
