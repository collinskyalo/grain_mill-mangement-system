-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2026 at 11:20 AM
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
-- Database: `grain_mill`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `full_name`, `email`, `password`, `created_at`) VALUES
(1, 'Collins Kyalo', 'collinskyalo995@gmail.com', '$2y$10$RQra3Ac.sokqMl/3iWPMMe/B2kG3kbaDM7fjYgeFwNo1TqJjT6u5y', '2026-03-05 05:48:53');

-- --------------------------------------------------------

--
-- Table structure for table `deliveries`
--

CREATE TABLE `deliveries` (
  `id` int(11) NOT NULL,
  `farmer_id` int(11) NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `price_per_kg` decimal(10,2) NOT NULL,
  `selling_price` decimal(10,2) DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `delivery_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `sync_status` tinyint(4) DEFAULT 0,
  `grain_type` varchar(50) DEFAULT NULL,
  `payment_status` varchar(20) DEFAULT 'Pending',
  `profit` decimal(10,2) GENERATED ALWAYS AS ((`selling_price` - `price_per_kg`) * `quantity`) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `deliveries`
--

INSERT INTO `deliveries` (`id`, `farmer_id`, `quantity`, `price_per_kg`, `selling_price`, `total_amount`, `delivery_date`, `created_at`, `sync_status`, `grain_type`, `payment_status`) VALUES
(16, 16, 10000.00, 90.00, 150.00, 900000.00, '2026-04-02', '2026-04-02 06:31:31', 0, 'Maize', 'Paid'),
(17, 17, 5000.00, 250.00, 300.00, 1250000.00, '2026-04-02', '2026-04-02 10:10:41', 0, 'Wheat', 'Paid'),
(19, 19, 4000.00, 150.00, 200.00, 600000.00, '2026-04-02', '2026-04-02 10:11:44', 0, 'Wheat', 'Paid'),
(20, 20, 20000.00, 90.00, 140.00, 1800000.00, '2026-04-02', '2026-04-02 10:12:11', 0, 'Maize', 'Paid'),
(21, 25, 10000.00, 150.00, 200.00, 1500000.00, '2026-04-02', '2026-04-02 12:51:06', 0, 'Sorghum', 'Pending'),
(22, 26, 10000.00, 100.00, 150.00, 1000000.00, '2026-04-02', '2026-04-02 12:51:25', 0, 'Rice', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `farmers`
--

CREATE TABLE `farmers` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `national_id` varchar(50) NOT NULL,
  `location` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `sync_status` tinyint(4) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `farmers`
--

INSERT INTO `farmers` (`id`, `full_name`, `phone`, `national_id`, `location`, `created_at`, `sync_status`) VALUES
(16, 'collins kyalo', '0745555565', '4785985', 'ruiru', '2026-04-02 06:30:54', 0),
(17, 'Odeal McOllin', '0728168207', '444555566', 'Utalii', '2026-04-02 10:07:19', 0),
(19, 'Eliot Mwangi', '0712446235', '45552589', 'Gatundu', '2026-04-02 10:09:19', 0),
(20, 'Dennis Mwendwa', '074489656', '40003445', 'Sultan Hamud', '2026-04-02 10:10:01', 0),
(25, 'john', '074586548', '4475845', 'juja', '2026-04-02 12:49:44', 0),
(26, 'Gerald', '0741412545', '4478798', 'joji', '2026-04-02 12:50:30', 0);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `farmer_id` int(11) NOT NULL,
  `delivery_id` int(11) NOT NULL,
  `amount` decimal(12,2) DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `sync_status` tinyint(4) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `farmer_id`, `delivery_id`, `amount`, `payment_date`, `created_at`, `sync_status`) VALUES
(10, 16, 16, 900000.00, '2026-04-02', '2026-04-02 06:31:50', 0),
(11, 17, 17, 1250000.00, '2026-04-02', '2026-04-02 10:13:12', 0),
(15, 20, 20, 1800000.00, '2026-04-02', '2026-04-02 10:14:02', 0),
(16, 19, 19, 600000.00, '2026-04-02', '2026-04-02 10:14:11', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `deliveries`
--
ALTER TABLE `deliveries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_delivery_date` (`delivery_date`),
  ADD KEY `idx_farmer_id` (`farmer_id`),
  ADD KEY `idx_grain_type` (`grain_type`);

--
-- Indexes for table `farmers`
--
ALTER TABLE `farmers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `national_id` (`national_id`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `farmer_id` (`farmer_id`),
  ADD KEY `delivery_id` (`delivery_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `deliveries`
--
ALTER TABLE `deliveries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `farmers`
--
ALTER TABLE `farmers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `deliveries`
--
ALTER TABLE `deliveries`
  ADD CONSTRAINT `deliveries_ibfk_1` FOREIGN KEY (`farmer_id`) REFERENCES `farmers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`farmer_id`) REFERENCES `farmers` (`id`),
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`delivery_id`) REFERENCES `deliveries` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
