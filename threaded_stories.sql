-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2026 at 10:37 PM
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
-- Database: `threaded_stories`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `a_id` int(11) NOT NULL,
  `admin_name` varchar(100) NOT NULL,
  `phone` varchar(11) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`a_id`, `admin_name`, `phone`, `gender`, `email`, `address`, `password`) VALUES
(1, 'Kelta', '01428840460', 'Female', 'kelta@gmail.com', NULL, '$2y$10$kE13bvvltamL66NIZfqYlOM/3FlC9AoLPv5FOPxUYvrA54SkIcjQq');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `c_id` int(11) NOT NULL,
  `cust_name` varchar(100) NOT NULL,
  `phone` varchar(11) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`c_id`, `cust_name`, `phone`, `gender`, `email`, `password`) VALUES
(1, 'Atif Aslam', '', 'Other', 'atif@aiub.com', '$2y$10$HSuHBS1YOYz582O0g2N80OwLU8s7VkcubmE.5H7HRUwGLP0qeWQWC'),
(2, 'Alif', '', 'Other', 'alif@gmail.com', '$2y$10$DY/QMh1w1Be4Fw8gnYLYleuKiu4.TrIue9YkZTkfzOZ8OydLkntMO');

-- --------------------------------------------------------

--
-- Table structure for table `customer_order`
--

CREATE TABLE `customer_order` (
  `order_id` int(11) NOT NULL,
  `cust_name` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phone` varchar(11) NOT NULL,
  `kit_name` varchar(100) NOT NULL,
  `size` varchar(10) NOT NULL,
  `name_print` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `delivery_charge` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_order`
--

INSERT INTO `customer_order` (`order_id`, `cust_name`, `address`, `phone`, `kit_name`, `size`, `name_print`, `price`, `delivery_charge`) VALUES
(2, 'Alif Aslam', 'Gulistan', '01420420420', 'Germany (Home)', 'M', 'TORRES #7', 1450.00, 0.00),
(3, 'Alif Aslam', 'Gulistan', '01420420420', 'Germany (Home)', 'M', 'YAMAL #69', 1450.00, 130.00),
(4, 'Alif Aslam', 'Gulistan', '01420420420', 'Germany (Home)', 'XXL', '', 1200.00, 130.00);

-- --------------------------------------------------------

--
-- Table structure for table `custom_jersey`
--

CREATE TABLE `custom_jersey` (
  `id` int(11) NOT NULL,
  `team_name` varchar(100) NOT NULL,
  `amount` int(11) NOT NULL DEFAULT 1,
  `fabric` varchar(50) DEFAULT NULL,
  `player_name` varchar(50) DEFAULT NULL,
  `kit_number` varchar(10) DEFAULT NULL,
  `size` varchar(10) NOT NULL,
  `isGK` tinyint(1) NOT NULL DEFAULT 0,
  `sleeve` varchar(20) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `main_img` varchar(255) DEFAULT NULL,
  `gk_img` varchar(255) DEFAULT NULL,
  `additional` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `delivery_man`
--

CREATE TABLE `delivery_man` (
  `dm_id` int(11) NOT NULL,
  `deliman_name` varchar(100) NOT NULL,
  `phone` varchar(11) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `nid` varchar(20) NOT NULL,
  `blood_group` varchar(5) DEFAULT NULL,
  `operating_area` varchar(100) DEFAULT NULL,
  `vehicle` enum('cycle','bike') NOT NULL,
  `bike` varchar(100) DEFAULT NULL
) ;

-- --------------------------------------------------------

--
-- Table structure for table `jersey_catalogue`
--

CREATE TABLE `jersey_catalogue` (
  `jersey_id` int(11) NOT NULL,
  `kit_name` varchar(100) NOT NULL,
  `kit_type` varchar(50) NOT NULL,
  `caption` varchar(150) DEFAULT NULL,
  `collection` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `qtys` int(11) NOT NULL DEFAULT 0,
  `qtym` int(11) NOT NULL DEFAULT 0,
  `qtyl` int(11) NOT NULL DEFAULT 0,
  `qtyxl` int(11) NOT NULL DEFAULT 0,
  `qtyxxl` int(11) NOT NULL DEFAULT 0,
  `image_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jersey_catalogue`
--

INSERT INTO `jersey_catalogue` (`jersey_id`, `kit_name`, `kit_type`, `caption`, `collection`, `price`, `qtys`, `qtym`, `qtyl`, `qtyxl`, `qtyxxl`, `image_path`) VALUES
(3, 'Germany', 'Home', 'Germany Home Kit 2026-27', 'WORLD CUP COLLECTION', 1200.00, 50, 50, 70, 70, 60, 'Admin/uploads/1797625581_germ_home.webp');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`username`, `password`) VALUES
('alif@gmail.com', '$2y$10$DY/QMh1w1Be4Fw8gnYLYleuKiu4.TrIue9YkZTkfzOZ8OydLkntMO'),
('atif@aiub.com', '$2y$10$HSuHBS1YOYz582O0g2N80OwLU8s7VkcubmE.5H7HRUwGLP0qeWQWC');

-- --------------------------------------------------------

--
-- Table structure for table `order_track`
--

CREATE TABLE `order_track` (
  `track_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Preparing',
  `dm_id` int(11) DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_track`
--

INSERT INTO `order_track` (`track_id`, `order_id`, `status`, `dm_id`, `delivered_at`) VALUES
(1, 3, 'Preparing', NULL, NULL),
(4, 4, 'Preparing', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `payment_id` int(11) NOT NULL,
  `cust_name` varchar(100) NOT NULL,
  `order_id` int(11) NOT NULL,
  `method` varchar(20) NOT NULL,
  `number` varchar(20) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `address` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`payment_id`, `cust_name`, `order_id`, `method`, `number`, `amount`, `address`) VALUES
(3, 'Alif Aslam', 2, 'Cash COD', '01420420420', 1450.00, 'Gulistan'),
(4, 'Alif Aslam', 4, 'Nagad', '01420420420', 2780.00, 'Gulistan');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`a_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`c_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `customer_order`
--
ALTER TABLE `customer_order`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `custom_jersey`
--
ALTER TABLE `custom_jersey`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `delivery_man`
--
ALTER TABLE `delivery_man`
  ADD PRIMARY KEY (`dm_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `nid` (`nid`);

--
-- Indexes for table `jersey_catalogue`
--
ALTER TABLE `jersey_catalogue`
  ADD PRIMARY KEY (`jersey_id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `order_track`
--
ALTER TABLE `order_track`
  ADD PRIMARY KEY (`track_id`),
  ADD UNIQUE KEY `uq_order` (`order_id`),
  ADD KEY `dm_id` (`dm_id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `order_id` (`order_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `a_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `c_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `customer_order`
--
ALTER TABLE `customer_order`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `custom_jersey`
--
ALTER TABLE `custom_jersey`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `delivery_man`
--
ALTER TABLE `delivery_man`
  MODIFY `dm_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jersey_catalogue`
--
ALTER TABLE `jersey_catalogue`
  MODIFY `jersey_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_track`
--
ALTER TABLE `order_track`
  MODIFY `track_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_track`
--
ALTER TABLE `order_track`
  ADD CONSTRAINT `order_track_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `customer_order` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_track_ibfk_2` FOREIGN KEY (`dm_id`) REFERENCES `delivery_man` (`dm_id`) ON DELETE SET NULL;

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `customer_order` (`order_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
