-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 22, 2026 at 11:23 PM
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
(2, 'Atif Aslam', '01985642531', 'Male', 'atif@concert.aiub', NULL, '$2y$10$iFN5DUMtVLXPeR77C1DDXexS7Qz280tDPYnMI/3/30qzPnfdPxY7u'),
(3, 'Bruce Wayne', '01964358217', 'Male', 'bruce@batman.com', NULL, '$2y$10$nyRJn6kLk/qH2l6RuZ81D.oAgGsrmqyCGjr5FgM.eMuIohSyHqUce'),
(4, 'Alfred', '01849567328', 'Male', 'alfred@gmail.com', NULL, '$2y$10$EIb/1xBzuTdTqVQT3lt/POdpmBaufqdg6KoQKPt9zhfQ7HL4jYC.u'),
(5, 'Neha', '01964358217', 'Female', 'neha@gmail.com', NULL, '$2y$10$yuaZCJhDnxEuDWP/E12cPO29myeOAasLjQdOEUxxmMYtApR0ENlFO'),
(6, 'Hamim Mehdi Leo', '01729508246', 'Male', 'hamimmahdi2602@gmail.com', NULL, '$2y$10$SpDwAf.NBO9XfzbZSm7f3.RuqYAXLN56CPq/quMr18SDYQKTQGtPC'),
(7, 'Ohona', '01420420420', 'Male', 'ohona@gmail.com', NULL, '$2y$10$M29wBugJQA1ERxmyYTp5KOGCMk.SkiwaQJAXYveT0mzbRJUszdPSW'),
(11, 'admin', '01420420420', 'Male', 'admin@gmail.com', NULL, '$2y$10$CMrd4hg6.IpyTzpnzpbZQu3H.iCniw5Uxo54P2vic3MiByhkH2BTS'),
(12, 'Jahidul Alam', '01834567895', 'Male', 'jahid@gmail.com', NULL, '$2y$10$shngIMW1ZjAy7V73vN93huIBu7u/Gwcvp7YJYgGI9DBR8UEfMkkne'),
(13, 'Leo', '01729508246', 'Male', 'leo@gmail.com', NULL, '$2y$10$lt.AeA2afg0km8pvQXP8pOK6BhKSEAhTh2A5pdMEJTbwRorEKf/eK');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `c_id` int(11) NOT NULL,
  `cust_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`c_id`, `cust_name`, `email`, `password`) VALUES
(9, 'Utpal Shuvo', 'shuvo@gmail.com', '$2y$10$0YugKrpQ4aCYQea6MJeYz.2LKmVv17X/WZ/qtV3.oEUr0GH1Kttsq'),
(10, 'Tamim Iqbal', 'tamim@gmail.com', '$2y$10$Sv6.3udCp032pGop4IVu0uO2EgnAbXr/a41c4wHOovmD472J9cHNS'),
(11, 'Farhan', 'farhan@gmail.com', '$2y$10$BkiLQkNtl2nmDhDM42wF4e4YP96T5h/It.Tzjs74Zk2w19RG8T/Dm'),
(12, 'Raju', 'raju@gmail.com', '$2y$10$Jctd6TdHhh3oS6mS4UOL5uWFBaDmTINONi1Cit8O0x.R02tGcvwgy'),
(13, 'KKk', 'kk@gmail.com', '$2y$10$4ym.otBhVlx0PsAJTNssquY5Fa0vCQCj/tMdp9hikeGh/8/FyUZY6'),
(14, 'Farhan', 'fahan@gmail.com', '$2y$10$s6JJ88ndaFNx68jfZ3wXIeQ6UcYFGpnwDsKDAtyfggPLwNWH3D7ga'),
(15, 'Sakura', 'sakura@gmail.com', '$2y$10$L.Al3SSfV7Hc1TVOXekgFORU1D4FWrhb8M5kFEGRaU3pDUE.YTGoa');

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
(16, 'Ohona', 'Gulshan', '01426478121', 'Japan (Home)', 'XXL', '', 1200.00, 0.00),
(17, 'Shuvo', 'Savar', '01567898231', 'Argentina (Special Edition)', 'XL', 'MESSI #19', 1750.00, 130.00),
(18, 'Tamim Iqbal', 'Gulistan', '01420420420', 'FC Barcelona (Home)', 'XL', '', 1200.00, 0.00),
(19, 'Farhan ', 'Kuril', '01942526728', 'Brazil (Home)', 'XL', '', 1200.00, 0.00),
(20, 'Raju', '6/6,5/6 Nagar Chayaneer, Segunbagicha, Dhaka', '01942526728', 'Portugal (3rd kit)', 'M', '', 1200.00, 0.00),
(21, 'Diddy', 'Gulistan', '01426478121', 'Japan (Home)', 'M', '', 1200.00, 130.00),
(22, 'KKK', 'Gulshan', '01426478121', 'FC Barcelona (Home)', 'M', '', 1200.00, 130.00),
(23, 'Ohona', 'Savar', '01426478121', 'Real Madrid (Retro)', 'M', '', 1400.00, 130.00),
(24, 'Ohona', 'Savar', '01426478121', 'Real Madrid (Retro)', 'M', '', 1400.00, 130.00),
(25, 'Farhan ', '6/6,5/6 Nagar Chayaneer, Segunbagicha, Dhaka', '01942526728', 'Dortmund (Home)', 'M', '', 1200.00, 130.00),
(26, 'Sakura', 'Savar', '01420420420', 'Norway (Home)', 'M', '', 1200.00, 130.00);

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

--
-- Dumping data for table `custom_jersey`
--

INSERT INTO `custom_jersey` (`id`, `team_name`, `amount`, `fabric`, `player_name`, `kit_number`, `size`, `isGK`, `sleeve`, `price`, `main_img`, `gk_img`, `additional`) VALUES
(17, 'CS DYNAMOS', 8, 'box_mesh', 'Udoy', '1', 'L', 1, 'half', 450.00, '4a8ba097f5c49b34.webp', NULL, NULL),
(18, 'CS DYNAMOS', 8, 'box_mesh', 'Nafis', '99', 'L', 0, 'half', 450.00, '4a8ba097f5c49b34.webp', NULL, NULL),
(19, 'CS DYNAMOS', 8, 'box_mesh', 'Talha', '10', 'L', 0, 'half', 450.00, '4a8ba097f5c49b34.webp', NULL, NULL),
(20, 'CS DYNAMOS', 8, 'box_mesh', 'Rafi', '2', 'L', 0, 'half', 450.00, '4a8ba097f5c49b34.webp', NULL, NULL),
(21, 'CS DYNAMOS', 8, 'box_mesh', 'Abrar', '3', 'L', 0, 'half', 450.00, '4a8ba097f5c49b34.webp', NULL, NULL),
(22, 'CS DYNAMOS', 8, 'box_mesh', 'Abu Bakar', '4', 'L', 0, 'half', 450.00, '4a8ba097f5c49b34.webp', NULL, NULL),
(23, 'CS DYNAMOS', 8, 'box_mesh', 'Zamil', '5', 'L', 0, 'half', 450.00, '4a8ba097f5c49b34.webp', NULL, NULL),
(24, 'CS DYNAMOS', 8, 'box_mesh', 'Utsha', '7', 'L', 0, 'half', 450.00, '4a8ba097f5c49b34.webp', NULL, NULL);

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
  `bike_name` varchar(100) DEFAULT NULL,
  `bike` varchar(100) DEFAULT NULL
) ;

--
-- Dumping data for table `delivery_man`
--

INSERT INTO `delivery_man` (`dm_id`, `deliman_name`, `phone`, `gender`, `email`, `address`, `nid`, `blood_group`, `operating_area`, `vehicle`, `bike_name`, `bike`) VALUES
(2, 'Diddy', '01985642531', 'Male', 'diddy@oilly.com', 'Gulistan', '13245678912345678', 'AB-', 'Mohammadpur', 'bike', 'R15', 'Dhaka Metro-F-11-2354'),
(3, 'Sakib Al Hasan', '01542376593', 'Male', 'sakib@gmail.com', 'Uttara', '19240698918341678', 'AB-', 'Banani & Gulshan', 'cycle', NULL, NULL),
(4, 'Kartik Boshak', '01845632953', 'Male', 'kartik@gmail.com', 'Malibag', '13245170912845018', 'B-', 'Dhanmondi', 'bike', 'Suzuki Gixer', 'Dhaka Metro-F-51-2470'),
(6, 'Joy', '01420420420', 'Male', 'joy@gmail.com', 'Jatrabari', '58544691918348678', 'AB-', 'Mohammadpur', 'cycle', NULL, NULL),
(7, 'Firoz', '01729508246', 'Male', 'firoz@gmail.com', 'Segunbagicha', '7796083009', 'B+', 'Banani & Gulshan', 'cycle', NULL, NULL),
(9, 'Tamim Iqbal', '01779411301', 'Female', 'iqbal@gmail.com', 'mirpur', '15245170942045000', 'AB+', 'Mirpur', 'bike', 'Suzuki Gixer', 'Dhaka Metro-L-69-3361'),
(10, 'Naruto', '01845692345', 'Male', 'naruto@gmail.com', 'Japan', '12345678912345670', 'AB-', 'Banani & Gulshan', 'cycle', NULL, NULL),
(11, 'Kakashi', '01314652345', 'Male', 'kaka@gmail.com', 'Japan', '12345678912341110', 'AB-', 'Mohammadpur', 'cycle', NULL, NULL);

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
(4, 'Brazil', 'Home', 'Brazil Home Kit 2026-27', 'WORLD CUP COLLECTION', 1200.00, 40, 40, 60, 60, 50, 'Admin/uploads/1797663151_brazil_home.webp'),
(5, 'Japan', 'Home', 'Japan Home Kit 2026-27', 'WORLD CUP COLLECTION', 1200.00, 50, 50, 60, 70, 60, 'Admin/uploads/1797663192_japan_home.webp'),
(6, 'Argentina', 'Special Edition', 'Argentina LM10 Special Edition Kit', 'TRENDING', 1500.00, 10, 10, 10, 10, 10, 'Admin/uploads/1797663235_argentina_home_lm10.webp'),
(7, 'Dortmund', 'Home', 'Dortmund Home Kit 2026-27', 'CLUB COLLECTION', 1200.00, 50, 50, 60, 40, 50, 'Admin/uploads/1797666573_dortmund_home.webp'),
(8, 'England', 'Retro', 'England Retro Home Kit 1998', 'RETRO', 1500.00, 50, 50, 50, 50, 50, 'Admin/uploads/1797795212_england_home_retro.webp'),
(9, 'Portugal', '3rd kit', 'Portugal Black 3rd Kit 2026-27', 'WORLD CUP COLLECTION', 1200.00, 80, 80, 100, 100, 60, 'Admin/uploads/1797795687_portugal_3rd.webp'),
(11, 'FC Barcelona', 'Away', 'FC Barcelona', 'CLUB COLLECTION', 1200.00, 50, 50, 50, 50, 50, 'Admin/uploads/1797795818_fcb_away.webp'),
(12, 'FC Barcelona', 'Home', 'FC Barcelona Home Kit 2026-27', 'CLUB COLLECTION', 1200.00, 50, 50, 50, 50, 50, 'Admin/uploads/1797795846_fcb_home.webp'),
(13, 'Real Madrid', 'Home', 'Real Madrid Home Kit 2026-27', 'CLUB COLLECTION', 1200.00, 50, 50, 50, 50, 50, 'Admin/uploads/1797866220_rma_home.webp'),
(14, 'Real Madrid', 'Retro', 'Real Madrid 3rd Kit Retro 2017-18', 'WORLD CUP COLLECTION', 1400.00, 80, 80, 80, 80, 80, 'Admin/uploads/1797866279_rma_17_3rd_retro.webp'),
(15, 'Norway', 'Home', 'Norway Home Kit 2026-27', 'WORLD CUP COLLECTION', 1200.00, 50, 50, 50, 50, 50, 'Admin/uploads/1797866315_norway_home.webp'),
(16, 'Spain', 'Away', 'Spain Away Kit 2026-27', 'WORLD CUP COLLECTION', 1200.00, 50, 50, 50, 50, 50, 'Admin/uploads/1797974521_spain_away.webp');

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
('alfred@gmail.com', '$2y$10$EIb/1xBzuTdTqVQT3lt/POdpmBaufqdg6KoQKPt9zhfQ7HL4jYC.u'),
('bruce@batman.com', '$2y$10$nyRJn6kLk/qH2l6RuZ81D.oAgGsrmqyCGjr5FgM.eMuIohSyHqUce'),
('fahan@gmail.com', '$2y$10$s6JJ88ndaFNx68jfZ3wXIeQ6UcYFGpnwDsKDAtyfggPLwNWH3D7ga'),
('farhan@gmail.com', '$2y$10$BkiLQkNtl2nmDhDM42wF4e4YP96T5h/It.Tzjs74Zk2w19RG8T/Dm'),
('firoz@gmail.com', '$2y$10$5D6He8bjrn1p2.9wilzp1evpVeiDKDSemEr7Q7cPIkEPOB1ZR7v8K'),
('hamimmahdi2602@gmail.com', '$2y$10$SpDwAf.NBO9XfzbZSm7f3.RuqYAXLN56CPq/quMr18SDYQKTQGtPC'),
('iqbal@gmail.com', '$2y$10$p7O97zquQweKqTiXEXxf..gXEc1BDm3hoylOYLRr7OUaMZ6LUgMTe'),
('joy@gmail.com', '$2y$10$mv4/v1y8XlNUHDjkou7h..VMUll9AAOHOelTY9RvXBW6lnGNpJh/q'),
('kaka@gmail.com', '$2y$10$6KB/OZw.JOhxCYU1Xo5MeORS01L1V3suPPtnwsSVX8oP6EiMyluI6'),
('kartik@gmail.com', '$2y$10$M2rrSd4/SaL3a6ctz1cPlO4ScwTNLCLsG3l3KnDWhu41/eyz0J1fW'),
('kk@gmail.com', '$2y$10$4ym.otBhVlx0PsAJTNssquY5Fa0vCQCj/tMdp9hikeGh/8/FyUZY6'),
('naruto@gmail.com', '$2y$10$EnqL3tdkg0ycmKSJm7w8J.rGOgBFHyfX5uqyjlu6iJAMBeTPqCFei'),
('neha@gmail.com', '$2y$10$yuaZCJhDnxEuDWP/E12cPO29myeOAasLjQdOEUxxmMYtApR0ENlFO'),
('ohona@gmail.com', '$2y$10$xf14ybi8PkO2JgA1EA0QT.85nlgha8J/EY/f0jh3pStfdf4CSlELq'),
('raju@gmail.com', '$2y$10$Jctd6TdHhh3oS6mS4UOL5uWFBaDmTINONi1Cit8O0x.R02tGcvwgy'),
('sakura@gmail.com', '$2y$10$L.Al3SSfV7Hc1TVOXekgFORU1D4FWrhb8M5kFEGRaU3pDUE.YTGoa'),
('shuvo@gmail.com', '$2y$10$0YugKrpQ4aCYQea6MJeYz.2LKmVv17X/WZ/qtV3.oEUr0GH1Kttsq'),
('tamim@gmail.com', '$2y$10$Sv6.3udCp032pGop4IVu0uO2EgnAbXr/a41c4wHOovmD472J9cHNS');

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
(36, 16, 'Delivered', 4, '2026-12-21 15:32:39'),
(39, 17, 'Delivered', 4, NULL),
(48, 18, 'Delivered', 6, NULL),
(50, 19, 'Delivered', 6, NULL),
(51, 20, 'Delivered', 6, NULL),
(54, 21, 'Delivered', 6, NULL),
(55, 22, 'Delivered', 11, NULL),
(56, 24, 'Delivered', 7, NULL),
(57, 25, 'Delivered', 11, NULL),
(58, 26, 'Delivered', 10, NULL),
(60, 23, 'Delivered', 10, NULL);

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
(11, 'Ohona', 16, 'Cash COD', '01426478121', 1200.00, 'Gulshan'),
(12, 'Shuvo', 17, 'Nagad', '01567898231', 1880.00, 'Savar'),
(13, 'Tamim Iqbal', 18, 'Nagad', '01420420420', 1200.00, 'Gulistan'),
(14, 'Farhan ', 19, 'bKash', '01942526728', 1200.00, 'Kuril'),
(15, 'Raju', 20, 'bKash', '01942526728', 1200.00, '6/6,5/6 Nagar Chayaneer, Segunbagicha, Dhaka'),
(16, 'Diddy', 21, 'Cash COD', '01426478121', 1330.00, 'Gulistan'),
(17, 'KKK', 22, 'Cash COD', '01426478121', 1330.00, 'Gulshan'),
(18, 'Ohona', 23, 'bKash', '01426478121', 1530.00, 'Savar'),
(19, 'Ohona', 24, 'bKash', '01426478121', 1530.00, 'Savar'),
(20, 'Farhan ', 25, 'Cash COD', '01942526728', 1330.00, '6/6,5/6 Nagar Chayaneer, Segunbagicha, Dhaka'),
(21, 'Sakura', 26, 'Cash COD', '01420420420', 1330.00, 'Savar');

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
  MODIFY `a_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `c_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `customer_order`
--
ALTER TABLE `customer_order`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `custom_jersey`
--
ALTER TABLE `custom_jersey`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `delivery_man`
--
ALTER TABLE `delivery_man`
  MODIFY `dm_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jersey_catalogue`
--
ALTER TABLE `jersey_catalogue`
  MODIFY `jersey_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `order_track`
--
ALTER TABLE `order_track`
  MODIFY `track_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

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
