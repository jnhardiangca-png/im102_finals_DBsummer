-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 28, 2026 at 12:28 PM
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
-- Database: `im102_final_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `customer_name`, `phone_number`, `address`, `created_at`) VALUES
(1, 'Pedro Dela Cruz', '09171234567', 'Purok 1, Barangay San Jose', '2026-06-28 10:16:11'),
(2, 'Liza Garcia', '09181234567', 'Purok 2, Barangay San Pedro', '2026-06-28 10:16:11'),
(3, 'Ramon Bautista', '09191234567', 'Purok 3, Barangay San Roque', '2026-06-28 10:16:11'),
(4, 'Cecilia Lim', '09201234567', 'Purok 4, Barangay San Isidro', '2026-06-28 10:16:11'),
(5, 'Benito Cruz', '09211234567', 'Purok 5, Barangay San Miguel', '2026-06-28 10:16:11'),
(6, 'Nina Santos', '09221234567', 'Purok 6, Barangay San Juan', '2026-06-28 10:16:11'),
(7, 'Rico Villanueva', '09231234567', 'Purok 7, Barangay San Vicente', '2026-06-28 10:16:11'),
(8, 'Sharon Mendoza', '09241234567', 'Purok 8, Barangay San Lorenzo', '2026-06-28 10:16:11'),
(9, 'Danny Torres', '09251234567', 'Purok 9, Barangay San Pablo', '2026-06-28 10:16:11'),
(10, 'Rosa Fernandez', '09261234567', 'Purok 10, Barangay San Rafael', '2026-06-28 10:16:11'),
(11, 'Marlon Reyes', '09271234567', 'Purok 11, Barangay San Antonio', '2026-06-28 10:16:11'),
(12, 'Teresa Cruz', '09281234567', 'Purok 12, Barangay San Diego', '2026-06-28 10:16:11'),
(13, 'Jessa Valdez', '09291234567', 'Purok 13, Barangay San Luis', '2026-06-28 10:16:11'),
(14, 'Tito Santos', '09301234567', 'Purok 14, Barangay San Nicolas', '2026-06-28 10:16:11'),
(15, 'Aileen Manalo', '09311234567', 'Purok 15, Barangay San Emilio', '2026-06-28 10:16:11');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_name`, `category`, `price`, `stock_quantity`, `created_at`) VALUES
(1, 'Haircut', 'Service', 250.00, 50, '2026-06-28 10:16:11'),
(2, 'Hair Color', 'Service', 800.00, 30, '2026-06-28 10:16:11'),
(3, 'Blow Dry', 'Service', 180.00, 40, '2026-06-28 10:16:11'),
(4, 'Hair Treatment', 'Service', 600.00, 25, '2026-06-28 10:16:11'),
(5, 'Shaving', 'Service', 150.00, 35, '2026-06-28 10:16:11'),
(6, 'Beard Trim', 'Service', 120.00, 45, '2026-06-28 10:16:11'),
(7, 'Wash & Style', 'Service', 220.00, 38, '2026-06-28 10:16:11'),
(8, 'Scalp Treatment', 'Service', 350.00, 20, '2026-06-28 10:16:11'),
(9, 'Straightening', 'Service', 700.00, 22, '2026-06-28 10:16:11'),
(10, 'Perm', 'Service', 900.00, 18, '2026-06-28 10:16:11'),
(11, 'Hot Towel Service', 'Add-on', 80.00, 60, '2026-06-28 10:16:11'),
(12, 'Hair Serum', 'Product', 320.00, 30, '2026-06-28 10:16:11'),
(13, 'Shampoo', 'Product', 180.00, 40, '2026-06-28 10:16:11'),
(14, 'Conditioner', 'Product', 180.00, 40, '2026-06-28 10:16:11'),
(15, 'Hair Oil', 'Product', 220.00, 35, '2026-06-28 10:16:11');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `sale_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `customer_id`, `product_id`, `quantity`, `total_amount`, `sale_date`, `created_at`) VALUES
(1, 1, 1, 1, 250.00, '2026-06-01', '2026-06-28 10:16:11'),
(2, 2, 3, 1, 180.00, '2026-06-02', '2026-06-28 10:16:11'),
(3, 3, 5, 1, 150.00, '2026-06-03', '2026-06-28 10:16:11'),
(4, 4, 2, 1, 800.00, '2026-06-04', '2026-06-28 10:16:11'),
(5, 5, 4, 1, 600.00, '2026-06-05', '2026-06-28 10:16:11'),
(6, 6, 6, 1, 120.00, '2026-06-06', '2026-06-28 10:16:11'),
(7, 7, 8, 1, 350.00, '2026-06-07', '2026-06-28 10:16:11'),
(8, 8, 7, 1, 220.00, '2026-06-08', '2026-06-28 10:16:11'),
(9, 9, 9, 1, 700.00, '2026-06-09', '2026-06-28 10:16:11'),
(10, 10, 10, 1, 900.00, '2026-06-10', '2026-06-28 10:16:11'),
(11, 11, 11, 2, 160.00, '2026-06-11', '2026-06-28 10:16:11'),
(12, 12, 12, 1, 320.00, '2026-06-12', '2026-06-28 10:16:11'),
(13, 13, 13, 1, 180.00, '2026-06-13', '2026-06-28 10:16:11'),
(14, 14, 14, 1, 180.00, '2026-06-14', '2026-06-28 10:16:11'),
(15, 15, 15, 1, 220.00, '2026-06-15', '2026-06-28 10:16:11');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','staff') NOT NULL DEFAULT 'staff',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'Admin User', 'admin', 'admin@thuglife.com', '$2y$10$gIUJYfzKA6RcHeZQUs5UdOpPx7J/VdAJgOXbnT0xzL5uSnNYlU/KS', 'admin', '2026-06-28 10:16:11'),
(2, 'Stylist One', 'stylist1', 'stylist1@thuglife.com', '$2y$10$3XPBih649QyUa6maBipVEOfcAVNYbG..rtqVE1yk.u5vaxwaO9rEi', 'staff', '2026-06-28 10:16:11'),
(3, 'Stylist Two', 'stylist2', 'stylist2@thuglife.com', '$2y$10$HlMdFpFRWMQFg9HkEmi4qOocOxBGnmVjSmaOxnX6d2mwiVnLzltcq', 'staff', '2026-06-28 10:16:11'),
(4, 'Reception One', 'reception1', 'reception1@thuglife.com', '$2y$10$PEd6A6IhMPABWFv4gxwPSeNQ8z0tWE1c.Ey/dWZZl4SQmNT4JKerm', 'staff', '2026-06-28 10:16:11'),
(5, 'Reception Two', 'reception2', 'reception2@thuglife.com', '$2y$10$wpq/EBxBSRNad11ebO8sZOJGlp.qvJb3FB1DSAEowbuIIefimmgUm', 'staff', '2026-06-28 10:16:11'),
(6, 'Mark Santos', 'mark', 'mark@thuglife.com', '$2y$10$2j.ihnK6u5/iPxkBcICoYeTVeGra45ayWES1kaIcGNcw7DE6TqYv.', 'staff', '2026-06-28 10:16:11'),
(7, 'Nina Cruz', 'nina', 'nina@thuglife.com', '$2y$10$xXLwaskbjExkyJREAea.iuoGBD72At/TUJOO15Qnh9etanNiEzS5.', 'staff', '2026-06-28 10:16:11'),
(8, 'Rico Dela Vega', 'rico', 'rico@thuglife.com', '$2y$10$PTHDtvdzu.ZCBSPL.vowV.c3OIQ4Iiq8Mmt2w24CkxMRoQioE6VGy', 'staff', '2026-06-28 10:16:11'),
(9, 'Mia Flores', 'mia', 'mia@thuglife.com', '$2y$10$LOXTa.Ltrb7qLrRzHDYx6.v4YqLCBUN0REagE97hdVH2b6sCUTTb2', 'staff', '2026-06-28 10:16:11'),
(10, 'Jules Ramos', 'jules', 'jules@thuglife.com', '$2y$10$JENUGjFSZ0EhJhERRDhQoeR4pa84e8up/qVwbDI/hzqxIxGPMJ2WC', 'admin', '2026-06-28 10:16:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sales_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
